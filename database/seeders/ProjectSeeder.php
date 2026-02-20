<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use App\Models\TimeLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // Create Corporate Roles
        $admin = User::firstOrCreate(['email' => 'admin@company.com'], [
            'name' => 'Admin User',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        $manager = User::firstOrCreate(['email' => 'manager@company.com'], [
            'name' => 'Project Manager',
            'password' => Hash::make('password'),
            'role' => 'manager'
        ]);

        $dev = User::firstOrCreate(['email' => 'dev@company.com'], [
            'name' => 'Senior Developer',
            'password' => Hash::make('password'),
            'role' => 'contributor'
        ]);

        // Create Projects
        $p1 = Project::create([
            'title' => 'Cloud Infrastructure Migration',
            'status' => 'in-progress',
            'category' => 'IT Infrastructure',
            'due_date' => now()->addDays(30),
            'estimated_hours' => 120,
            'actual_hours' => 45.5,
        ]);

        $p2 = Project::create([
            'title' => 'API Gateway Refactoring',
            'status' => 'to-do',
            'category' => 'Backend Development',
            'due_date' => now()->addDays(15),
            'estimated_hours' => 40,
            'actual_hours' => 0,
        ]);

        // Attach Members
        $p1->members()->attach([$admin->id, $manager->id, $dev->id]);
        $p2->members()->attach([$manager->id, $dev->id]);

        // Add Dependency (P1 must finish before P2 starts)
        $p2->blockedBy()->attach($p1->id);

        // Add Time Logs
        TimeLog::create([
            'project_id' => $p1->id,
            'user_id' => $dev->id,
            'hours' => 8.5,
            'note' => 'Configuring AWS EC2 instances'
        ]);
    }
}
