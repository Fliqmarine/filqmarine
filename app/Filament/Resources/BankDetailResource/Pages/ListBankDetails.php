<?php

namespace App\Filament\Resources\BankDetailResource\Pages;

use App\Filament\Resources\BankDetailResource;
use App\Models\BankDetail;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBankDetails extends ListRecords
{
    protected static string $resource = BankDetailResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Create Bank Detail')->after(function ($data) {
                $bank = BankDetail::whereAccountNo($data['account_no'])->first();
                $bank->created_by = auth()->id();
                $bank->save();
            }),
        ];
    }
}
