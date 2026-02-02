<div>
    <div style="height: 130vh;width: 50vw;overflow:auto;">
        <button wire:click="$dispatch('closeSlideover')"
                type="button"
                class="btn btn-danger absolute top-2 right-2"
                style="right:30px;background:#a30000;color:white;font-weight:bolder;font-size:16px;padding:2px 6px;">
            X Close
        </button>

        @php
            use App\Models\Audit;
            use App\Models\Stock;
            use App\Models\User;
            use App\Models\StockEntry;
            use App\Models\ContactVessel;
            use App\Models\ContactList;

            $stockId = $this->stock_id;
            $stock = Stock::find($stockId);

            if (!$stock) {
                echo "<div style='padding:20px;color:red;'>Stock not found.</div>";
                return;
            }

            $stockEntry = StockEntry::find($stock->stock_id);

            // Preload related models
            $vessels = ContactVessel::pluck('vessel_name', 'id')->toArray();
            $clients = ContactList::pluck('name', 'id')->toArray();
            $suppliers = ContactList::pluck('name', 'id')->toArray();
            $stations = ContactList::pluck('station_code', 'id')->toArray();

            // Get audits for stock + stock entry
            $audits = Audit::where(function ($q) use ($stock) {
                    $q->where('auditable_type', 'App\\Models\\Stock')
                      ->where('auditable_id', $stock->id);
                })
                ->orWhere(function ($q) use ($stock) {
                    $q->where('auditable_type', 'App\\Models\\StockEntry')
                      ->where('auditable_id', $stock->stock_id);
                })
                ->orderBy('created_at', 'desc')
                ->get()
                ->groupBy(fn ($a) => \Carbon\Carbon::parse($a->created_at)->format('Y-m-d'));

            function mapValue($value, $map) {
                if (is_array($value)) {
                    return implode(', ', array_map(fn($v) => $map[$v] ?? $v, $value));
                }
                return $map[$value] ?? $value;
            }
        @endphp

        <div class="filament-modal-header px-4 py-2 bg-gray-300">
            <h2 class="filament-modal-heading text-xl font-bold tracking-tight">
                Logs for {{ $stockEntry->stock_entry_no ?? "Stock#" }}
            </h2>
        </div>

        <div style="padding: 3%">
            @if($audits->isEmpty())
                <p style="color:gray;">No audit logs found for this stock.</p>
            @else
                @foreach($audits as $date => $dateLogs)
                    @php
                        $userGroups = $dateLogs->groupBy('user_id');
                    @endphp
                    <h3 style="margin-top:15px;color:#4a4a4a;font-weight:600;">
                        📅 {{ \Carbon\Carbon::parse($date)->setTimezone('Asia/Kolkata')->format('F d, Y h:i A') }}
                    </h3>
                @foreach($userGroups as $userId => $logs)
                        @php
                            $user = User::find($userId);

                            // Prepare canonical fields for the entire user/date group
                            $canonicalKeys = [
                                'client' => ['client', 'client_id'],
                                'vessel' => ['vessel', 'vessel_id'],
                                'supplier' => ['supplier', 'supplier_id'],
                                'station_code' => ['station_code', 'origin_station_id']
                            ];

                            $preloadedMaps = [
                                'vessel' => $vessels,
                                'client' => $clients,
                                'supplier' => $suppliers,
                                'station_code' => $stations
                            ];

                            $mergedChanges = [];

                            foreach($logs as $audit) {
                                $old = json_decode($audit->old_values, true) ?? [];
                                $new = json_decode($audit->new_values, true) ?? [];

                                $allKeys = array_unique(array_merge(array_keys($old), array_keys($new)));

                                foreach($allKeys as $key) {
                                    // Get canonical key
                                    $canonical = $key;
                                    foreach ($canonicalKeys as $can => $group) {
                                        if (in_array($key, $group)) { $canonical = $can; break; }
                                    }

                                    // Only store the first occurrence per canonical key
                                    if(!isset($mergedChanges[$canonical])) {
                                        $oldValue = $old[$key] ?? '';
                                        $newValue = $new[$key] ?? '';

                                        // Map IDs to names if needed
                                        if(isset($preloadedMaps[$canonical])) {
                                            $oldValue = mapValue($oldValue, $preloadedMaps[$canonical]);
                                            $newValue = mapValue($newValue, $preloadedMaps[$canonical]);
                                        }

                                        if($oldValue != $newValue) {
                                            $mergedChanges[$canonical] = [
                                                'event' => $audit->event,
                                                'old' => $oldValue,
                                                'new' => $newValue
                                            ];
                                        }
                                    }
                                }
                            }
                        @endphp

                        <h4 style="margin-top:10px;color:#002a7a;font-weight:600;">
                            👤 {{ $user->name ?? 'System' }}
                        </h4>

                        <table border="1" cellpadding="6" style="border-collapse: collapse; width: 100%; font-size:13px; margin-top:5px;">
                            <thead style="background:#f5f5f5;">
                            <tr>
                                <th style="width:10%;">Event</th>
                                <th style="width:15%;">Field</th>
                                <th>Old Value</th>
                                <th>New Value</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($mergedChanges as $field => $change)
                                <tr>
                                    <td>{{ ucfirst($change['event']) }}</td>
                                    <td><strong>{{ ucfirst(str_replace('_', ' ', $field)) }}</strong></td>
                                    <td>{{ is_array($change['old']) ? json_encode($change['old']) : $change['old'] }}</td>
                                    <td>{{ is_array($change['new']) ? json_encode($change['new']) : $change['new'] }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    @endforeach
                @endforeach

            @endif
        </div>
    </div>
</div>
