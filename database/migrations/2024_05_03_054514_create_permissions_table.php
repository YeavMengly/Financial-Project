<?php

use App\Models\User;
use App\Models\Permission;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 151);
            $table->string('attribute')->nullable();
            $table->mediumtext('keywords')->nullable();
            $table->timestamps();
        });

        $attributes = [
            // តួនាទី
            'roles'                  => [
                'view'   => 'role.index',
                'create' => 'role.create',
                'edit'   => 'role.edit',
                'delete' => 'role.destroy',
            ],

            /**
             *   Begin Credit
             */
            // ឥណទានអនុម័ត
            'credit'                  => [
                'show'   => 'initialBudgetVoucher.index',
                'view'   => 'beginVoucher.index',
                'create' => 'beginVoucher.create',
                'edit'   => 'beginVoucher.edit',
                'delete' => 'beginVoucher.destroy',
            ],

            // និយ័តថវិកា
            'budget.control'                  => [
                'show'   => 'voucherLoan.index',
                'view'   => 'voucher.index',
                'create' => 'voucher.create',
                'edit'   => 'voucher.edit',
                'delete' => 'voucher.destroy',
            ],

            /**
             *   Begin Credit allocation
             */
            // បំណែងបែកចែកថវិកា
            'budget.allocation'                  => [
                'view'   => 'budgetAllocation.index',
                'create' => 'budgetAllocation.create',
                'edit'   => 'budgetAllocation.edit',
                'delete' => 'budgetAllocation.destroy',
            ],

            /**
             *   Expenditure guarantee and Payment
             */
            // ធានាចំណាយ
            'expenditure.guarantee'                  => [
                'show'   => 'initialVoucher.index',
                'view'   => 'budgetVoucher.index',
                'create' => 'budgetVoucher.create',
                'edit'   => 'budgetVoucher.edit',
                'delete' => 'budgetVoucher.destroy',
            ],

            // ទូទាត់
            'payment'                  => [
                'show'   => 'initialMandate.index',
                'view'   => 'budgetMandate.index',
                'create' => 'budgetMandate.create',
                'edit'   => 'budgetMandate.edit',
                'delete' => 'budgetMandate.destroy',
            ],

            /**
             *   Start Supplies
             */

            // គម្រោង
            'project'                  => [
                'show'   => 'initialProject.index',
                'view'   => 'project.index',
                'create' => 'project.create',
                'edit'   => 'project.edit',
                'delete' => 'project.destroy',
            ],

            // ប្រេងឥន្ធនៈ
            'duel.entry'                  => [
                'show'   => 'initialDuelEntry.index',
                'view'   => 'duelEntry.index',
                'create' => 'duelEntry.create',
                'edit'   => 'duelEntry.edit',
                'delete' => 'duelEntry.destroy',
            ],

            'duel.release'                  => [
                'show'   => 'initialDuelRelease.index',
                'view'   => 'duelRelease.index',
                'create' => 'duelRelease.create',
                'edit'   => 'duelRelease.edit',
                'delete' => 'duelRelease.destroy',
            ],

            // សម្ភារៈផ្គត់ផ្គង់
            'material.entry'                  => [
                'show'   => 'initialMaterialEntry.index',
                'view'   => 'materialEntry.index',
                'create' => 'materialEntry.create',
                'edit'   => 'materialEntry.edit',
                'delete' => 'materialEntry.destroy',
            ],
            'material.release'                  => [
                'show'   => 'initialMaterialRelease.index',
                'view'   => 'materialRelease.index',
                'create' => 'materialRelease.create',
                'edit'   => 'materialRelease.edit',
                'delete' => 'materialRelease.destroy',
            ],

            /**
             *   End Supplies
             */

            /**
             *   Start Ultity
             */
            // រដ្ឋករទឹក
            'water'                  => [
                'show'   => 'initialWater.index',
                'view'   => 'water.index',
                'create' => 'water.create',
                'edit'   => 'water.edit',
                'delete' => 'water.destroy',
            ],

            // អគ្គិសនី
            'electric'                  => [
                'show'   => 'initialElectric.index',
                'view'   => 'electric.index',
                'create' => 'electric.create',
                'edit'   => 'electric.edit',
                'delete' => 'electric.destroy',
            ],
            /**
             *   End Ultity
             */

            /**
             *   Start Content
             */

            //  កំណត់ឆ្នាំ
            'content.ministries'                  => [
                'view'   => 'ministries.index',
                'create' => 'ministries.create',
                'edit'   => 'ministries.edit',
                'delete' => 'ministries.destroy',
            ],

            // ជំពូក
            'content.chapters'                  => [
                'show'   => 'initialChapter.index',
                'view'   => 'chapters.index',
                'create' => 'chapters.create',
                'edit'   => 'chapters.edit',
                'delete' => 'chapters.destroy',
            ],

            // គណនី
            'content.accounts'                  => [
                'show'   => 'initialAccount.index',
                'view'   => 'accounts.index',
                'create' => 'accounts.create',
                'edit'   => 'accounts.edit',
                'delete' => 'accounts.destroy',
            ],

            // អនុគណនី
            'content.sub.accounts'                  => [
                'show'   => 'initialAccountSub.index',
                'view'   => 'accountSub.index',
                'create' => 'accountSub.create',
                'edit'   => 'accountSub.edit',
                'delete' => 'accountSub.destroy',
            ],

            // កម្មវិធី
            'content.program'                  => [
                'show'   => 'initialProgram.index',
                'view'   => 'program.index',
                'create' => 'program.create',
                'edit'   => 'program.edit',
                'delete' => 'program.destroy',
            ],

            // អនុកម្មវិធី
            'content.program.sub'                  => [
                'view'   => 'program.sub.index',
                'create' => 'program.sub.create',
                'edit'   => 'program.sub.edit',
                'delete' => 'program.sub.destroy',
            ],

            // ចង្កោម
            'content.cluster'                  => [
                'view'   => 'cluster.index',
                'create' => 'cluster.create',
                'edit'   => 'cluster.edit',
                'delete' => 'cluster.destroy',
            ],

            // អង្គភាព
            'content.agency'                  => [
                'show'   => 'initialAgency.index',
                'view'   => 'agency.index',
                'create' => 'agency.create',
                'edit'   => 'agency.edit',
                'delete' => 'agency.destroy',
            ],

            // ប្រភេទចំណាយ
            'content.expense.type'                  => [
                'view'   => 'expenseType.index',
                'create' => 'expenseType.create',
                'edit'   => 'expenseType.edit',
                'delete' => 'expenseType.destroy',
            ],

            // មន្ត្រីរាជការ
            'content.employee'                  => [
                'view'   => 'employees.index',
                'create' => 'employees.create',
                'edit'   => 'employees.edit',
                'delete' => 'employees.destroy',
                // 'import' => 'employees.import'
            ],

            /**
             *   End Content
             */


            /**
             *   Start Mission
             */
            // បេសកកម្ម
            'missions'                  => [
                'show'   => 'initialMission.index',
                'view'   => 'missions.index',
                'create' => 'missions.create',
                'edit'   => 'missions.edit',
                'delete' => 'missions.destroy',
            ],

            /**
             *   End Mission
             */

            /**
             *   Start Revenue
             */
            // ចំណូលសេវាសាធារណៈ
            'revenue'                  => [
                'show'   => 'initialRevenue.index',
                'view'   => 'revenueSettlement.index',
                'create' => 'revenueSettlement.create',
                'edit'   => 'revenueSettlement.edit',
                'delete' => 'revenueSettlement.destroy',
            ],

            // កំណត់មុខងារសេវាសាធារណៈ
            'content.public.service'                  => [
                // 'show'   => 'initialPublicService.index',
                'view'   => 'publicServices.index',
                'create' => 'publicServices.create',
                'edit'   => 'publicServices.edit',
                'delete' => 'publicServices.destroy',
            ],
             'content.agency.service'                  => [
                // 'show'   => 'initialPublicService.index',
                'view'   => 'agencyAllocation.index',
                'create' => 'agencyAllocation.create',
                'edit'   => 'agencyAllocation.edit',
                'delete' => 'agencyAllocation.destroy',
            ],

            /**
         *   End Revenue
         */

            /**
         *   Start Report
         */


            // របាយការណ៍បេសកកម្ម
            /**
         *   End Report
         */

        ];

        $admin_permission = [];
        Permission::whereNotNull('id')->delete();

        foreach ($attributes as $key => $attribute) {
            $permission            = new Permission;
            $permission->name      = str_replace('_', ' ', $key);
            $permission->attribute = $key;
            $permission->keywords  = $attribute;
            $permission->save();
            foreach ($attribute as $index => $permit) {
                $admin_permission[] = trim($permit);
            }
            $user                  = User::first();
            $user->permissions     = $admin_permission;
            $user->save();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};
