<x-filament::page>

    <style>
        /* ======================
           BASE (DARK AS-IS)
        ====================== */
        .type-card {
            background: linear-gradient(180deg, #141414, #101010);
            border-radius: 16px;
            padding: 22px;
            border: 1px solid rgba(255, 255, 255, 0.06);
            transition: all .25s ease;
            position: relative;
        }

        .type-card::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 16px;
            opacity: 0;
            transition: .25s ease;
            box-shadow:
                0 0 0 1px rgba(249, 115, 22, .6),
                0 0 25px rgba(249, 115, 22, .15);
        }

        .type-card:hover::after {
            opacity: 1;
        }

        .type-card:hover {
            transform: translateY(-4px);
            background: linear-gradient(180deg, #171717, #121212);
        }

        .type-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: rgba(249, 115, 22, .15);
            color: #fb923c;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        /* ======================
           LIGHT MODE ONLY
        ====================== */
        html:not(.dark) .type-card {
            background: #f6f3ee !important;
            border: 1px solid #f59e0b;
        }

        html:not(.dark) .type-card:hover {
            background: #f3efe8 !important;
        }

        html:not(.dark) .type-icon {
            background: #e7e2da;
            color: #92400e;
        }

        html:not(.dark) .type-card h3 {
            color: #0f172a;
        }

        html:not(.dark) .type-card p {
            color: #374151;
        }
    </style>

    <div class="space-y-8">

        <div>
            <p class="text-gray-400 mt-1">
                Choose how this assignment will be created
            </p>
        </div>

        <div class="h-6"></div>

        <div class="grid grid-cols-1 md:grid-cols-6 gap-8">

            {{-- Assignment --}}
            <a
                href="{{ \App\Filament\Resources\AssignmentResource::getUrl('create', [
                    'course_id' => request('record')
                ]) }}"
                class="type-card group"
            >
                <div class="flex items-start gap-4">
                    <div class="type-icon">📄</div>
                    <div>
                        <h3 class="text-lg font-bold group-hover:text-orange-400">
                            Assignment
                        </h3>
                        <p class="text-sm mt-1">
                            Classic assignment (file upload / manual grading)
                        </p>
                    </div>
                </div>
            </a>

            {{-- Assignment + AI --}}
            <a
                href="{{ \App\Filament\Resources\AssignmentResource::getUrl('create', [
                    'course_id' => request('record'),
                    'type' => 'ai'
                ]) }}"
                class="type-card group"
            >
                <div class="flex items-start gap-4">
                    <div class="type-icon">🤖</div>
                    <div>
                        <h3 class="text-lg font-bold group-hover:text-orange-400">
                            Assignment + AI
                        </h3>
                        <p class="text-sm mt-1">
                            Assignment with AI auto grading
                        </p>
                    </div>
                </div>
            </a>

        </div>

    </div>

</x-filament::page>