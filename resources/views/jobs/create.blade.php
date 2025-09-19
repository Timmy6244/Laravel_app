<x-layout>
    <x-slot name="heading">
        Create
    </x-slot>
    <form method="POST" action="/jobs">
        @csrf
        <div class="space-y-12">
          <div class="border-b border-gray-900/10 pb-12">
            <h2 class="text-base/7 font-semibold text-gray-900">Create a new Job</h2>
            <p class="mt-1 text-sm/6 text-gray-600">We need a handful of details from you.</p>
      
            <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                {{-- Title input --}}
              <x-form-field>
                <div class="mt-2">
                  <x-form-label for="title">Title</x-form-label>
                  <x-form-input id="title" type="text" name="title" placeholder="CEO" required/>
                </div>
                {{-- Error handling for title --}}
              <x-form-error name="title"></x-form-error>
              </x-form-field>
              {{-- Salary input --}}
              <x-form-field>
                <div class="mt-2">
                  <x-form-label for="salary">Salary</x-form-label>
                  <x-form-input id="salary" type="text" name="salary" placeholder="$300" required/>
                </div>
                {{-- Error handling for title --}}
              <x-form-error name="salary"></x-form-error>
              </x-form-field>
            </div>
          </div>
        </div>
      
        <div class="mt-6 flex items-center justify-end gap-x-6">
          <x-button href="/" class="text-sm/6 font-semibold text-gray-900">Cancel</x-button>
          <x-form-button type="submit">Save</x-form-button>
        </div>
      </form>
      
      
      
</x-layout>