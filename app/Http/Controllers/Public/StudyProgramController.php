<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function __invoke(): View
    {
        $programs = StudyProgram::query()
            ->active()
            ->ordered()
            ->get()
            ->map(fn (StudyProgram $program) => [
                'code' => $program->code,
                'name' => $program->name,
                'degree' => $program->degree,
                'degree_label' => $program->degree === 'D4' ? 'Sarjana Terapan' : 'Diploma Tiga',
                'department' => $program->department,
                'accreditation' => filled($program->accreditation) ? $program->accreditation : '-',
                'icon' => filled($program->icon) ? $program->icon : 'school',
                'description' => $program->description ?? '',
            ])
            ->values()
            ->all();

        return view('pages.study-programs', [
            'header' => [
                'eyebrow' => 'Pendidikan Vokasi',
                'title' => 'Program Studi',
                'subtitle' => 'Pilih jalur pendidikan vokasi yang sesuai dengan minat dan karier Anda. Seluruh program studi dirancang berbasis praktik dan kemitraan industri.',
            ],
            'degrees' => [
                ['value' => 'all', 'label' => 'Semua Jenjang'],
                ['value' => 'D3', 'label' => 'D3 — Diploma Tiga'],
                ['value' => 'D4', 'label' => 'D4 — Sarjana Terapan'],
            ],
            'programs' => $programs,
        ]);
    }
}
