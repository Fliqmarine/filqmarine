<?php

namespace App\Services;

use Filament\Notifications\Notification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Sync records to SAP with improved error handling and readability
 */
class SAPSyncService
{
    private const TIMEOUT_SECONDS = 30;
    private const MAX_RETRY_ATTEMPTS = 1;

    public function syncRecordsToSAP($records): array
    {
        try {
            // Prepare orders data
            $orders = $this->prepareOrdersData($records);

            if (empty($orders)) {
                return $this->errorResponse('No valid orders to sync');
            }

            // Send to SAP API
            $response = $this->sendToSAPAPI($orders);

            // Process response
            $result = $this->processResponse($response, $records);

            // Send notification
            $this->sendNotification($result);

            return $result;

        } catch (\Exception $e) {
            \Log::error('SAP Sync failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'records_count' => count($records)
            ]);

            $this->sendErrorNotification($e->getMessage());

            return $this->errorResponse($e->getMessage());
        }
    }

    private function prepareOrdersData($records): array
    {
        $orders = [];

        foreach ($records as $record) {
            try {
                // Load geStockDetails relationship if not already loaded
                if (!$record->relationLoaded('geStockDetails')) {
                    $record->load('geStockDetails');
                }

                $orderData = $this->mapRecordToOrder($record);

                // Validate required fields
                if ($this->validateOrderData($orderData)) {
                    $orders[] = $orderData;
                } else {
                    \Log::warning('Invalid order data skipped', [
                        'record_id' => $record->id,
                        'po_number' => $record->po_sap_number
                    ]);
                }

            } catch (\Exception $e) {
                \Log::error('Failed to prepare order data', [
                    'record_id' => $record->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        return $orders;
    }

    private function mapRecordToOrder($record): array
    {
        // Load geStockDetails if not already loaded
        $geStockDetails = $record->geStockDetails ?? collect();

        // Calculate boolean flags based on all stock details
        $isHeavyWeight = $geStockDetails->where('is_heavy_weight', true)->isNotEmpty();
        $isOddSize = $geStockDetails->where('is_odd_size', true)->isNotEmpty();
        $isDangerousGoods = $geStockDetails->where('is_dangerous_goods', true)->isNotEmpty();

        // Collect weight and dimension values
        $weights = $geStockDetails->pluck('weight')->filter()->toArray();
        $dimensions = $geStockDetails->pluck('dimension')->filter()->toArray();

        // Create comma-separated strings
        $weightString = !empty($weights) ? implode(', ', $weights) : ($record->weight ?? '');
        $dimensionString = !empty($dimensions) ? implode(', ', $dimensions) : ($record->dimension ?? '');

        return [
            'forwarderName' => "FLIQ",
            'poRequestNumber' => $record->po_request_number,
            'poSAPNumber' => $record->po_sap_number,
            'orderStatus' => $record->order_status,
            'orderDescription' => $record->order_description,
            'isHeavyWeight' => $isHeavyWeight,
            'isOddSize' => $isOddSize,
            'isDangerousGoods' => $isDangerousGoods,
            'weight' => $weightString,
            'dimension' => $dimensionString,
            'transportMode' => $record->transport_mode,
            'stockDate' => $record->stock_date ? $record->stock_date->format('Ymd') : "",
            'packStatus' => $record->pack_status,
            'gescoOrderNo' => $record->gesco_order_no,
            'currentLocation' => $record->current_location,
            'deliveryDate' => $record->delivery_date  ? $record->delivery_date->format('Ymd') :  "",
        ];
    }

    private function validateOrderData(array $orderData): bool
    {
        $requiredFields = ['poSAPNumber', 'forwarderName', 'orderStatus'];

        foreach ($requiredFields as $field) {
            if (empty($orderData[$field])) {
                return false;
            }
        }

        return true;
    }

    private function sendToSAPAPI(array $orders): \Illuminate\Http\Client\Response
    {
        $attempts = 0;
        $lastException = null;

        while ($attempts < self::MAX_RETRY_ATTEMPTS) {
            try {
                $attempts++;

                \Log::info('Sending data to SAP API', [
                    'attempt' => $attempts,
                    'payload' => $orders,
                    'orders_count' => count($orders)
                ]);

                $requestPayload = ['orders' => $orders];
                $response = Http::timeout(self::TIMEOUT_SECONDS)
                    ->withBasicAuth(
                        config('sap.username'),
                        config('sap.password')
                    )
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json',
                    ])
                    ->post(config('sap.url'), $requestPayload);

                if ($response->successful()) {
                    return $response;
                }

                // Log non-successful response
                \Log::warning('SAP API returned non-successful response', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'url' => config('sap.url'),
                    'attempt' => $attempts,
                    'request_data' => $requestPayload
                ]);

                if ($attempts >= self::MAX_RETRY_ATTEMPTS) {
                    throw new \Exception(
                        "SAP API failed after {$attempts} attempts. Status: {$response->status()}"
                    );
                }

                // Wait before retry (exponential backoff)
                sleep(pow(2, $attempts - 1));

            } catch (\Illuminate\Http\Client\ConnectionException $e) {
                $lastException = $e;
                \Log::error('SAP API connection failed', [
                    'attempt' => $attempts,
                    'error' => $e->getMessage()
                ]);

                if ($attempts >= self::MAX_RETRY_ATTEMPTS) {
                    throw new \Exception(
                        "Failed to connect to SAP API after {$attempts} attempts: " . $e->getMessage()
                    );
                }

                sleep(pow(2, $attempts - 1));

            } catch (\Illuminate\Http\Client\RequestException $e) {
                $lastException = $e;
                \Log::error('SAP API request failed', [
                    'attempt' => $attempts,
                    'error' => $e->getMessage()
                ]);

                throw $e; // Don't retry on request exceptions
            }
        }

        throw $lastException ?? new \Exception('Unknown error occurred during SAP API call');
    }

    /**
     * @throws \Exception
     */
    private function processResponse(\Illuminate\Http\Client\Response $response, $records): array
    {
        $responseData = $response->json();

        Log::info('SAP API response',[ $responseData]);
        //{
        //  "response": {
        //    "root": {
        //      "invoice": {
        //        "PO_NUMBER": "2610037693",
        //        "STATUS": "S",
        //        "MESSAGE": "PO details updated"
        //      }
        //    }
        //  }
        //}

        $successCount = 0;
        $errorCount = 0;
        $errors = [];

        if (!isset($responseData['response']['root']['invoice'])) {
            throw new \Exception('Invalid response format from SAP API');
        }

        $invoices = $responseData['response']['root']['invoice'];

        // Handle single invoice object or array of invoices
        if (!is_array($invoices)) {
            // If it's a single object, wrap it in an array
            $invoices = [$invoices];
        }

        // Check if we have a sequential array or associative array (single invoice)
        if (isset($invoices['PO_NUMBER'])) {
            $invoices = [$invoices];
        }

        foreach ($invoices as $invoice) {
            try {
                $poNumber = $invoice['PO_NUMBER'] ?? null;

                if (!$poNumber) {
                    $errorCount++;
                    $errors[] = 'Missing PO_NUMBER in invoice response'."<br/>";
                    continue;
                }

                $record = $records->firstWhere('po_sap_number', $poNumber);

                if (!$record) {
                    $errorCount++;
                    $errors[] = "Record not found for PO Number: {$poNumber}"."<br/>";
                    continue;
                }

                $status = $invoice['STATUS'] ?? 'UNKNOWN';
                $message = $invoice['MESSAGE'] ?? 'No message';

                $record->update([
                    'sync_status' => $status,
                    'sync_message' => $message,
                    'synced_at' => now(),
                ]);

                if (strtoupper($status) === 'S') {
                    $successCount++;
                } else {
                    $errorCount++;
                    $errors[] = "PO {$poNumber}: {$message}";
                }

            } catch (\Exception $e) {
                $errorCount++;
                $errors[] = "Failed to process invoice: " . $e->getMessage()."<br/>";

                \Log::error('Failed to process invoice', [
                    'invoice' => $invoice,
                    'error' => $e->getMessage()
                ]);
            }
        }

        return [
            'success' => $errorCount === 0,
            'total_processed' => count($invoices),
            'success_count' => $successCount,
            'error_count' => $errorCount,
            'errors' => $errors,
            'message' => $this->generateResultMessage($successCount, $errorCount)
        ];
    }

    private function generateResultMessage(int $successCount, int $errorCount): string
    {
        if ($errorCount === 0) {
            return "All {$successCount} records synced successfully";
        }

        if ($successCount === 0) {
            return "Failed to sync records"."<br/>";
        }

        return "{$successCount} records synced successfully, {$errorCount} failed";
    }

    private function sendNotification(array $result): void
    {
        $notificationType = $result['success'] ? 'success' : 'warning';

        if ($result['error_count'] > 0 && $result['success_count'] === 0) {
            $notificationType = 'danger';
        }

        $notification = Notification::make()
            ->title('SAP Sync Status')
            ->body($result['message']);

        if (!empty($result['errors']) && count($result['errors']) <= 5) {
            $errors = collect($result['errors'])->unique()->toArray();
            $notification->body(
                $result['message'] . "\n" . implode("\n", $errors)
            );
        }

        $notification->{$notificationType}()->send();
    }

    private function sendErrorNotification(string $error): void
    {
        Notification::make()
            ->title('SAP Sync Failed')
            ->body("Error: {$error}")
            ->danger()
            ->send();
    }

    private function errorResponse(string $message): array
    {
        return [
            'success' => false,
            'total_processed' => 0,
            'success_count' => 0,
            'error_count' => 1,
            'errors' => [$message],
            'message' => $message
        ];
    }
}
