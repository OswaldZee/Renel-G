<?php

namespace Database\Seeders;

use App\Models\FocusArea;
use App\Models\Permission;
use App\Models\Role;
use App\Models\ProjectCategory;
use App\Models\PostCategory;
use Illuminate\Database\Seeder;

class FoundationSeeder extends Seeder
{
    public function run(): void
    {
        $permissionLabels = [
            'dashboard.view' => 'View dashboard', 'content.manage' => 'Manage stories and pages',
            'projects.manage' => 'Manage projects', 'impact.manage' => 'Manage impact statistics',
            'donations.manage' => 'Manage donations and exports', 'enquiries.manage' => 'Manage enquiries',
            'settings.manage' => 'Manage website settings', 'users.manage' => 'Manage administrators',
            'media.manage' => 'Manage media library',
        ];
        foreach ($permissionLabels as $name => $label) Permission::updateOrCreate(['name' => $name], ['label' => $label]);

        $roleLabels = ['super-administrator' => 'Super Administrator', 'administrator' => 'Administrator', 'content-editor' => 'Content Editor', 'finance-manager' => 'Finance / Donations Manager'];
        $roles = [];
        foreach ($roleLabels as $name => $label) $roles[$name] = Role::updateOrCreate(['name' => $name], ['label' => $label]);
        $all = array_keys($permissionLabels);
        $roles['super-administrator']->permissions()->sync(Permission::whereIn('name', $all)->pluck('id'));
        $roles['administrator']->permissions()->sync(Permission::whereIn('name', ['dashboard.view', 'content.manage', 'projects.manage', 'impact.manage', 'donations.manage', 'enquiries.manage', 'settings.manage', 'media.manage'])->pluck('id'));
        $roles['content-editor']->permissions()->sync(Permission::whereIn('name', ['dashboard.view', 'content.manage', 'projects.manage', 'impact.manage', 'media.manage'])->pluck('id'));
        $roles['finance-manager']->permissions()->sync(Permission::whereIn('name', ['dashboard.view', 'donations.manage'])->pluck('id'));

        $focusAreas = [
            'Women Empowerment and Gender Equality', 'Child Protection and Children’s Rights',
            'Youth Empowerment and Development', 'Disability Inclusion and Accessibility',
            'Human Rights and Social Justice', 'Community Development and Advocacy',
        ];
        foreach ($focusAreas as $order => $title) {
            $slug = \Illuminate\Support\Str::slug($title);
            FocusArea::updateOrCreate(['slug' => $slug], ['title' => $title, 'sort_order' => $order + 1, 'introduction' => 'Renel Ghana Foundation works to advance dignity, equal opportunity and participation in this area.', 'is_published' => true]);
            ProjectCategory::updateOrCreate(['slug' => $slug], ['name' => $title]);
        }
        PostCategory::updateOrCreate(['slug' => 'news-and-updates'], ['name' => 'News & updates']);
    }
}
