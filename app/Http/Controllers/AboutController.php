<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class AboutController extends Controller
{
    /**
     * Tampilkan halaman Tentang Kami (About Us).
     */
    public function index(Request $request): View
    {
        $teamMembers = [
            [
                'name' => 'Abdul Hakim Fatur Rochman',
                'nim' => '187241111',
                'role' => 'Scrum Master / Project Lead',
                'github' => 'https://github.com/AbdulHakimFaturR',
                'username' => 'AbdulHakimFaturR',
                'initials' => 'AH',
                'avatar' => 'https://github.com/AbdulHakimFaturR.png?size=400',
                'bio' => 'Coordinates sprint planning, backlog prioritization, team alignment, and ensures product milestones stay on track.',
                'skills' => ['Agile & Scrum', 'Product Strategy', 'QA Review'],
            ],
            [
                'name' => 'Ivan Raditya Prisetyo',
                'nim' => '187241072',
                'role' => 'Fullstack Developer & CI/CD',
                'github' => 'https://github.com/Ivan-Raditya',
                'username' => 'Ivan-Raditya',
                'initials' => 'IR',
                'avatar' => 'https://github.com/Ivan-Raditya.png?size=400',
                'bio' => 'Builds end-to-end Laravel features, automated deployment pipelines, and integrates the multimodal duplicate detection flow.',
                'skills' => ['Laravel', 'CI/CD', 'System Integration'],
            ],
            [
                'name' => 'Isa Jahwa Fatimiyah',
                'nim' => '187241029',
                'role' => 'Frontend & Auth Developer',
                'github' => 'https://github.com/isajahwa',
                'username' => 'isajahwa',
                'initials' => 'IJ',
                'avatar' => 'https://github.com/isajahwa.png?size=400',
                'bio' => 'Crafts responsive Tailwind CSS interfaces, accessible component systems, and seamless authentication & OTP flows.',
                'skills' => ['Tailwind CSS', 'Blade UI', 'Auth & UX'],
            ],
            [
                'name' => 'Muhammad Fikhlas Hakim Arya Maulana',
                'nim' => '187241034',
                'role' => 'Backend & Security Developer',
                'github' => 'https://github.com/fikhlassm',
                'username' => 'fikhlassm',
                'initials' => 'MF',
                'avatar' => 'https://github.com/fikhlassm.png?size=400',
                'bio' => 'Architects database schemas, role-based access control, API security, and reliable bug report processing services.',
                'skills' => ['PHP 8.5', 'Security', 'Database Design'],
            ],
        ];

        return view('about', compact('teamMembers'));
    }
}
