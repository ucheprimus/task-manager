<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TaskProjectSeeder extends Seeder
{
    public function run(): void
    {
        // Create demo user
        $user = User::create([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Create projects
        $projects = [
            'Website Redesign',
            'Mobile App Development',
            'Marketing Campaign',
            'Personal Goals',
            'Team Meetings'
        ];

        $createdProjects = [];
        foreach ($projects as $projectName) {
            $createdProjects[] = Project::create([
                'user_id' => $user->id,
                'name' => $projectName
            ]);
        }

        // Create tasks for each project
        $tasks = [
            // Website Redesign tasks
            ['Design homepage layout', $createdProjects[0]->id],
            ['Create color palette', $createdProjects[0]->id],
            ['Optimize for mobile', $createdProjects[0]->id],
            ['Add contact form', $createdProjects[0]->id],
            ['Test cross-browser compatibility', $createdProjects[0]->id],
            
            // Mobile App tasks
            ['Set up user authentication', $createdProjects[1]->id],
            ['Design splash screen', $createdProjects[1]->id],
            ['Implement push notifications', $createdProjects[1]->id],
            ['Test on iOS devices', $createdProjects[1]->id],
            ['Test on Android devices', $createdProjects[1]->id],
            
            // Marketing Campaign tasks
            ['Plan social media posts', $createdProjects[2]->id],
            ['Write email newsletter', $createdProjects[2]->id],
            ['Design campaign graphics', $createdProjects[2]->id],
            ['Track campaign metrics', $createdProjects[2]->id],
            ['Create landing page', $createdProjects[2]->id],
            
            // Personal Goals tasks
            ['Learn Laravel 11', $createdProjects[3]->id],
            ['Read 2 books this month', $createdProjects[3]->id],
            ['Exercise 3 times a week', $createdProjects[3]->id],
            ['Meditate daily', $createdProjects[3]->id],
            
            // Team Meetings tasks
            ['Schedule weekly sync', $createdProjects[4]->id],
            ['Prepare agenda', $createdProjects[4]->id],
            ['Book meeting room', $createdProjects[4]->id],
            ['Send meeting notes', $createdProjects[4]->id],
            
            // General tasks (no project)
            ['Review pending emails', null],
            ['Update documentation', null],
            ['Backup database', null],
        ];

        foreach ($tasks as $index => $taskData) {
            Task::create([
                'user_id' => $user->id,
                'project_id' => $taskData[1],
                'name' => $taskData[0],
                'priority' => $index + 1,
                'created_at' => now()->subDays(rand(0, 30))
            ]);
        }

        $this->command->info('Demo data seeded successfully!');
        $this->command->info('Login with: demo@example.com / password');
    }
}