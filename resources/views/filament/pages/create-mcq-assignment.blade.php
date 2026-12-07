<x-filament::page>

    <div class="max-w-3xl space-y-8">

        <p class="text-gray-400">
            Start by adding basic information. You will add questions next.
        </p>

        <form wire:submit.prevent="create" class="space-y-6">

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Assignment Title
                </label>
                <input type="text" wire:model.defer="assignmentTitle" class="w-full rounded-lg border-gray-300 dark:border-gray-700
                           bg-white dark:bg-gray-900
                           text-gray-900 dark:text-white
                           focus:ring-primary-500 focus:border-primary-500" required />
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Description
                </label>
                <textarea wire:model.defer="description" rows="3" class="w-full rounded-lg border-gray-300 dark:border-gray-700
                           bg-white dark:bg-gray-900
                           text-gray-900 dark:text-white
                           focus:ring-primary-500 focus:border-primary-500"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Due Date
                </label>
                <input type="date" wire:model.defer="due_date" class="w-full rounded-lg border-gray-300 dark:border-gray-700
                           bg-white dark:bg-gray-900
                           text-gray-900 dark:text-white
                           focus:ring-primary-500 focus:border-primary-500" />
            </div>

            <div class="pt-4">
                <x-filament::button type="submit" color="warning">
                    Continue to Questions
                </x-filament::button>
            </div>

        </form>

    </div>

</x-filament::page>