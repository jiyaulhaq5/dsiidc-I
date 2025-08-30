<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Events\AfterSheet;

class DocketExport implements FromCollection, WithHeadings, WithEvents, ShouldAutoSize
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    // The data for the Excel sheet
    public function collection()
    {
        return $this->data->map(function ($docket) {
            return [
                $docket->DocketNo,
                $docket->DocketDate,
                $docket->ATMCRMId,
                $docket->Client,
                $docket->RequestedDate,
                $docket->RequestedBy,
                $docket->Consignor,
                $docket->ConsignorName ,
                $docket->ConsignorAddress,
                $docket->ConsignorCity,
                $docket->ConsignorState,
                $docket->ConsignorPincode ,

                $docket->Consignee,
                $docket->ConsigneeName,
                $docket->ConsigneeCity,
                $docket->ConsigneeState,
                $docket->ConsigneeAddress,
                $docket->ConsigneePincode,

                $docket->TypeofMovement,
                $docket->Vender,
                $docket->PickupDate,
                $docket->BankName,
                $docket->PickupBranch,
                $docket->DeliveryBranch,
                $docket->PickupStatus,
                $docket->CurrentStatus,
                $docket->DeliveryDate,
                $docket->DocketStatus,
            ];
        });
    }

    // Define fixed headings
    public function headings(): array
    {
        return [
            'Docket Number', 'Docket Date', 'ATM / CRM Id', 'Client', 'Requested Date', 'Requested By',
            'Consignor', 'Consignor Name', 'Consignor Address', 'Consignor City', 'Consignor State', 'Consignor Pin Code',
            'Consignee', 'Consignee Name', 'Consignee Address', 'Consignee City', 'Consignee State', 'Consignee Pin Code',
            'Type of Movement', 'Vender', 'Pickup Date', 'Bank Name', 
            'Pickup Branch', 'Delivery Branch', 'Pickup Status', 'Current Status', 
            'Delivery Date', 'Docket Status'
        ];
    }

    // Add events for customization
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet;

                // Add autofilter to the heading row
                $sheet->setAutoFilter('A1:R1'); // Adjust range to include all headings

                // Add dropdowns for specific columns (e.g., "Client", "Vender", "BankName")
                $clients = ['Client1', 'Client2', 'Client3']; // Replace with actual client data
                $venders = ['Vender1', 'Vender2', 'Vender3']; // Replace with actual vender data
                $bankNames = ['Bank1', 'Bank2', 'Bank3']; // Replace with actual bank data

                // Add dropdowns using data validation
                $sheet->getDelegate()->getCell('D2')->getDataValidation()
                    ->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST)
                    ->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_INFORMATION)
                    ->setAllowBlank(true)
                    ->setShowInputMessage(true)
                    ->setShowErrorMessage(true)
                    ->setShowDropDown(true)
                    ->setFormula1('"' . implode(',', $clients) . '"');

                $sheet->getDelegate()->getCell('J2')->getDataValidation()
                    ->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST)
                    ->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_INFORMATION)
                    ->setAllowBlank(true)
                    ->setShowInputMessage(true)
                    ->setShowErrorMessage(true)
                    ->setShowDropDown(true)
                    ->setFormula1('"' . implode(',', $venders) . '"');

                $sheet->getDelegate()->getCell('L2')->getDataValidation()
                    ->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST)
                    ->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_INFORMATION)
                    ->setAllowBlank(true)
                    ->setShowInputMessage(true)
                    ->setShowErrorMessage(true)
                    ->setShowDropDown(true)
                    ->setFormula1('"' . implode(',', $bankNames) . '"');
            },
        ];
    }
}