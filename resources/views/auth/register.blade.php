<x-layout>
    <x-slot name="heading">
        Register
    </x-slot>
    <form method="POST" action="/register">
        @csrf
        <div class="space-y-12">
          <div class="border-b border-gray-900/10 pb-12">
      
            <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                {{-- Title input --}}
              <x-form-field>
                <div class="mt-2">
                  <x-form-label for="name">Name</x-form-label>
                  <x-form-input id="name" type="text" name="name"/>
                </div>
                {{-- Error handling for name --}}
              <x-form-error name="name"></x-form-error>
              </x-form-field>
              {{-- email input --}}
              <x-form-field>
                <div class="mt-2">
                  <x-form-label for="email">Email</x-form-label>
                  <x-form-input id="email" type="email" name="email" />
                </div>
                {{-- Error handling for email --}}
              <x-form-error name="email"></x-form-error>
              </x-form-field>
              
              {{-- Password  --}}
              <x-form-field>
                <div class="mt-2">
                  <x-form-label for="password">Password</x-form-label>
                  <x-form-input id="password" type="password" name="password" />
                </div>
                {{-- Error handling for password --}}
              <x-form-error name="password"></x-form-error>
              </x-form-field>
              {{-- confrrmed password --}}
              <x-form-field>
                <div class="mt-2">
                  <x-form-label for="password_confirmation">Confirm Password</x-form-label>
                  <x-form-input id="password_confirmation" type="password" name="password_confirmation" />
                </div>
                {{-- Error handling for confirm-password --}}
              <x-form-error name="password_conformation"></x-form-error>
              </x-form-field>
            </div>
          </div>
        </div>
      
        <div class="mt-6 flex items-center justify-end gap-x-6">
          <x-button href="/" class="text-sm/6 font-semibold text-gray-900">Cancel</x-button>
          <x-form-button type="submit">Register</x-form-button>
        </div>
      </form>
      
      
      
</x-layout>