<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class DefaultRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::firstOrCreate([
            'slug' => 'SUPER_ADMIN',
        ], [
            'title'       => 'Super Admin',
            'description' => 'This is the super admin role.',
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
        Role::firstOrCreate([
            'slug' => 'ADMIN',
        ], [
            'title'       => 'Admin',
            'description' => 'This is the admin role.',
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
        Role::firstOrCreate([
            'slug' => 'MEMBER',
        ], [
            'title'       => 'Member,',
            'description' => 'This is the member, role.',
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
    }
}
