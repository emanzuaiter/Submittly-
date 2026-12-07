<?php

namespace App\Filament\Resources\AssignmentResource\Pages;

use App\Filament\Resources\AssignmentResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Validation\ValidationException;

class CreateAssignment extends CreateRecord
{
    protected static string $resource = AssignmentResource::class;

    public function mount(): void
    {
        abort_unless(request()->has('course_id'), 404);

        parent::mount();
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (($data['assignment_type'] ?? 'classic') === 'ai') {

            $data['is_ai'] = true;

            $total = collect($data['rubrics'] ?? [])
                ->sum(fn ($r) => (int) ($r['points'] ?? 0));

           
            if ($total !== 100) {
                throw ValidationException::withMessages([
                    'rubrics' => "Total rubric points must equal 100. Current: {$total}",
                ]);
            }

          
            $data['ai_max_score'] = $total; // المفروض 100

        } else {
           
            $data['assignment_type'] = 'classic';
            $data['is_ai'] = false;
            $data['ai_max_score'] = null;
        }

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return AssignmentResource::getUrl('index');
    }
}
