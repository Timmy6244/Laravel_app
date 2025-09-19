<x-layout>
    <x-slot name="heading">
        Log In
    </x-slot>
    <form method="POST" action="login">
        {{-- CSRF token for security --}}
        @csrf
        <div class="space-y-12">
          <div class="border-b border-gray-900/10 pb-12">
      
            <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
              
              {{-- email input --}}
              <x-form-field>
                <div class="mt-2">
                  <x-form-label for="email">Email</x-form-label>
                  <x-form-input id="email" type="email" name="email" required :value="old('email')"/>
                </div>
                {{-- Error handling for email --}}
              <x-form-error name="email"></x-form-error>
              </x-form-field>

              {{-- Password input --}}
              <x-form-field>
                <div class="mt-2">
                  <x-form-label for="password">Password</x-form-label>
                  <x-form-input id="password" type="password" name="password" required/>
                </div>
                {{-- Error handling for password--}}
              <x-form-error name="password"></x-form-error>
              </x-form-field>
            </div>
          </div>
        </div>
      
        <div class="mt-6 flex items-center justify-end gap-x-6">
          <x-button href="/" class="text-sm/6 font-semibold text-gray-900">Cancel</x-button>
          <x-form-button type="submit">Log In</x-form-button>
        </div>
      </form>
      
      
      
</x-layout>