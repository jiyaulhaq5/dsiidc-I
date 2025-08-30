<?php

namespace App\Imports;

use Auth;
use App\Models\DocketModel;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;

class DocketImport implements ToCollection, WithHeadingRow
{

    private function convertToDate($date)
    {
        if (empty($date)) {
            return null;
        }

        // Check if the value is in Excel's numeric date format
        if (is_numeric($date)) {
            return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($date)->format('Y-m-d');
        }

        // Handle dd-mm-yyyy format
        $parsedDate = \DateTime::createFromFormat('d-m-Y', $date);
        if ($parsedDate) {
            return $parsedDate->format('Y-m-d');
        }

        // Return null if the date is invalid
        throw new \Exception("Invalid date format: $date");
    }

    public function collection(Collection $rows)
    {

        
        
        foreach ($rows as $rowIndex => $row) {

            // Validate each row
            $validator = Validator::make($row->toArray(), [
                'tableid' => 'required|integer|min:1', // Compulsory, Autoincrement, Number
                'docketno' => 'required|max:255', // Compulsory, varchar
                'docketdate' => 'required', // Compulsory, Date
                'atmcrmid' => 'required|string|max:255', // Compulsory, varchar
                'client' => 'required|string|max:255', // Compulsory, varchar
                'requesteddate' => 'required', // Compulsory, Date
                'requestedby' => 'required|string|max:255', // Compulsory, varchar
                'docketstatus' => 'required|integer|min:1', // Compulsory, Autoincrement, Number
                
            ], 
            [
                'tableid.required' => "Row #{$rowIndex}: TableId is required.",
                'tableid.integer' => "Row #{$rowIndex}: TableId must be a valid number.",
                'docketno.required' => "Row #{$rowIndex}: DocketNo is required.",
                'docketdate.required' => "Row #{$rowIndex}: DocketDate is required.",
                'docketdate.date' => "Row #{$rowIndex}: DocketDate must be a valid date.",
                'atmcrmid.required' => "Row #{$rowIndex}: ATMCRMId is required.",
                'client.required' => "Row #{$rowIndex}: Client is required.",
                'requesteddate.required' => "Row #{$rowIndex}: RequestedDate is required.",
                'requesteddate.date' => "Row #{$rowIndex}: RequestedDate must be a valid date.",
                'requestedby.required' => "Row #{$rowIndex}: RequestedBy is required.",
                'docketstatus.required' => "Row #{$rowIndex}: dockets tatus is required.",
                'docketstatus.integer' => "Row #{$rowIndex}: docket status must be a valid number.",
            ]);

            // If validation fails, throw an exception with the error messages
            if ($validator->fails()) {
                throw ValidationException::withMessages($validator->errors()->toArray());
            }


            // If validation passes, insert the data
            DocketModel::create([
                'TableId' => $row['tableid'] ?? null,
                'DocketNo' => $row['docketno'],
                'DocketDate' => $this->convertToDate($row['docketdate']),
                'ATMCRMId' => $row['atmcrmid'],
                'Client' => $row['client'],
                'RequestedDate' => $this->convertToDate($row['requesteddate']),
                'RequestedBy' => $row['requestedby'],
                'Consignor' => $row['consignor'],
                'ConsignorName' => $row['consignorname'],
                'ConsignorMobileNo' => $row['consignormobileno'],
                'ConsignorAddress' => $row['consignoraddress'],
                'ConsignorCity' => $row['consignorcity'],
                'ConsignorState' => $row['consignorstate'],
                'ConsignorPincode' => $row['consignorpincode'],
                'Consignee' => $row['consignee'],
                'ConsigneeName' => $row['consigneename'],
                'ConsigneeMobileNo' => $row['consigneemobileno'],
                'ConsigneeAddress' => $row['consigneeaddress'],
                'ConsigneeCity' => $row['consigneecity'],
                'ConsigneeState' => $row['consigneestate'],
                'ConsigneePincode' => $row['consigneepincode'],

                'TypeofMovement' => $row['typeofmovement'],
                'typeofactivity' => $row['typeofactivity'],
                'PickupItem1' => $row['pickupitem1'],
                'PartNo1' => $row['partno1'],
                'PickupItem2' => $row['pickupitem2'],
                'PartNo2' => $row['partno2'],
                'PickupItem3' => $row['pickupitem3'],
                'PartNo3' => $row['partno3'],
                'PickupItem4' => $row['pickupitem4'],
                'PartNo4' => $row['partno4'],
                'PickupItem5' => $row['pickupitem5'],
                'PartNo5' => $row['partno5'],
                'Vender' => $row['vender'],
                'PackingType' => $row['packingtype'],
                'RateType' => $row['ratetype'],
                'Insurance' => $row['insurance'],
                'Remark' => $row['remark'],
                'NoOfGoods' => $row['noofgoods'],
                'InvoiceNo' => $row['invoiceno'],
                'InvoiceDate' => $this->convertToDate($row['invoicedate']),
                'Amount' => $row['amount'],
                'EWayBillNumber' => $row['ewaybillnumber'],
                'EWayGenerationDate' => $this->convertToDate($row['ewaygenerationdate']),
                'EWayExpiryDate' => $this->convertToDate($row['ewayexpirydate']),
                'PickupDate' => $this->convertToDate($row['pickupdate']),
                'BankName' => $row['bankname'],
                'PickupBranch' => $row['pickupbranch'],
                'DeliveryBranch' => $row['deliverybranch'],
                'AnyExtraChange' => $row['anyextrachange'],
                'AssetPresentAtWarehouse' => $row['assetpresentatwarehouse'],
                'PickupStatus' => $row['pickupstatus'],
                'CurrentStatus' => $row['currentstatus'],
                'DependentBy' => $row['dependentby'],
                'DeliveryDate' => $this->convertToDate($row['deliverydate']),
                'RecivedBy' => $row['recivedby'],
                'PickupDocument' => $row['pickupdocument'],
                'DeliveryDocument' => $row['deliverydocument'],
                'AnyOtherDocument' => $row['anyotherdocument'],
                'DocketCreatedBy' => $row['docketcreatedby'],
                'DocketCreatedById' => $row['docketcreatedbyid'],
                'DocketModifyedBy' => $row['docketmodifyedby'],
                'DocketModifiedDate' => $this->convertToDate($row['docketmodifieddate']),
                'DocketStatus' => $row['docketstatus'],
                'DocketRemark' => $row['docketremark'],
            ]);
        }
    }
}
