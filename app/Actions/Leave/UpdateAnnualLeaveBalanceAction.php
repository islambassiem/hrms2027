<?php

namespace App\Actions\Leave;

use App\Data\AnnualLeaveBalanceData;
use App\Models\AnnualLeaveBalance;
use App\Models\Employee;

class UpdateAnnualLeaveBalanceAction
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public AnnualLeaveBalanceData $data,
        public Employee $employee
    ) {
        //
    }

    public function handle(): AnnualLeaveBalance
    {
        $balance = AnnualLeaveBalance::query()
            ->where('employee_id', $this->employee->id)
            ->firstOrFail();

        $balance->update([
            'balance' => $this->data->balance,
        ]);

        return $balance;
    }
}
