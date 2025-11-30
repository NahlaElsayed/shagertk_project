<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Plan;
use App\Models\Permission;

class PlanPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        $primary = Plan::where('plan', 'primary')->first();
        $custom = Plan::where('plan', 'custom')->first();
        $advanced = Plan::where('plan', 'advanced')->first();
        $featured = Plan::where('plan', 'featured')->first();

        // الصلاحيات
        $add50Members = Permission::where('key', 'add_50_members')->first();
        $add500Members = Permission::where('key', 'add_500_members')->first();
        $add1000Members = Permission::where('key', 'add_1000_members')->first();
        $addunlimitedMembers = Permission::where('key', 'add_unlimited_members')->first();
        $uploadMedia = Permission::where('key', 'upload_media')->first();
        $domain = Permission::where('key', 'domain_reservation')->first();
        $paidTemplates = Permission::where('key', 'access_paid_templates')->first();
        $freeTemplates = Permission::where('key', 'access_free_templates')->first();
        $addLoaction = Permission::where('key', 'add_location')->first();
        $justApprovement = Permission::where('key', 'just_approving')->first();

        // // ربط الصلاحيات بالخطط
        $primary->permissions()->sync([$add50Members->id, $uploadMedia->id, $freeTemplates->id]);
        $advanced->permissions()->sync([$add500Members->id, $uploadMedia->id, $paidTemplates->id, $justApprovement->id]);
        $custom->permissions()->sync([$add1000Members->id, $uploadMedia->id, $paidTemplates->id, $addLoaction->id, $justApprovement->id]);
        $featured->permissions()->sync([$addunlimitedMembers->id, $uploadMedia->id, $domain->id, $paidTemplates->id, $addLoaction->id, $justApprovement->id]);
    }
}
