<x-guest-layout>
    <form method="POST" action="{{ route('register.token.submit', $invitation->registration_token) }}">
        @csrf

        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded">
            <p class="text-sm text-green-800">
                <strong>Invitation Details:</strong><br>
                Matriculation: {{ $invitation->matriculation_number }}<br>
                Email: {{ $invitation->email }}
            </p>
        </div>

        <!-- Matriculation Number (Read-only) -->
        <div>
            <x-input-label for="matriculation_number" :value="__('Matriculation Number')" />
            <x-text-input id="matriculation_number" 
                class="block mt-1 w-full bg-gray-100" 
                type="text" 
                :value="$invitation->matriculation_number" 
                readonly />
        </div>

        <!-- Email (Read-only) -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" 
                class="block mt-1 w-full bg-gray-100" 
                type="email" 
                :value="$invitation->email" 
                readonly />
        </div>

        <!-- Name -->
        <div class="mt-4">
            <x-input-label for="name" :value="__('Full Name')" />
            <x-text-input id="name" 
                class="block mt-1 w-full" 
                type="text" 
                name="name" 
                :value="old('name')" 
                required 
                autofocus 
                autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Phone -->
        <div class="mt-4">
            <x-input-label for="phone" :value="__('Phone Number')" />
            <x-text-input id="phone" 
                class="block mt-1 w-full" 
                type="text" 
                name="phone" 
                :value="old('phone')" 
                required 
                placeholder="+237 6XX XXX XXX" />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <!-- Faculty -->
        <div class="mt-4">
            <x-input-label for="faculty_id" :value="__('Faculty')" />
            <select id="faculty_id" 
                name="faculty_id" 
                class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" 
                required>
                <option value="">Select Faculty</option>
                @foreach($faculties as $faculty)
                    <option value="{{ $faculty->id }}" {{ old('faculty_id') == $faculty->id ? 'selected' : '' }}>
                        {{ $faculty->name }}
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('faculty_id')" class="mt-2" />
        </div>

        <!-- Department -->
        <div class="mt-4">
            <x-input-label for="department_id" :value="__('Department')" />
            <select id="department_id" 
                name="department_id" 
                class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" 
                required>
                <option value="">Select Department</option>
            </select>
            <x-input-error :messages="$errors->get('department_id')" class="mt-2" />
        </div>

        <!-- Option -->
        <div class="mt-4">
            <x-input-label for="option_id" :value="__('Option/Specialization')" />
            <select id="option_id" 
                name="option_id" 
                class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" 
                required>
                <option value="">Select Option</option>
            </select>
            <x-input-error :messages="$errors->get('option_id')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" 
                class="block mt-1 w-full"
                type="password"
                name="password"
                required 
                autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" 
                class="block mt-1 w-full"
                type="password"
                name="password_confirmation" 
                required 
                autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="ms-4">
                {{ __('Complete Registration') }}
            </x-primary-button>
        </div>

        <div class="mt-4 text-sm text-gray-600">
            <p><strong>Note:</strong> Your account will be reviewed by the university before activation. You will receive an email once your account is approved.</p>
        </div>
    </form>

    <script>
        // Fetch departments when faculty changes
        document.getElementById('faculty_id').addEventListener('change', function() {
            const facultyId = this.value;
            const departmentSelect = document.getElementById('department_id');
            const optionSelect = document.getElementById('option_id');
            
            // Clear departments and options
            departmentSelect.innerHTML = '<option value="">Select Department</option>';
            optionSelect.innerHTML = '<option value="">Select Option</option>';
            
            if (facultyId) {
                fetch(`/api/faculties/${facultyId}/departments`)
                    .then(response => response.json())
                    .then(data => {
                        data.forEach(department => {
                            const option = document.createElement('option');
                            option.value = department.id;
                            option.textContent = department.name;
                            departmentSelect.appendChild(option);
                        });
                    });
            }
        });

        // Fetch options when department changes
        document.getElementById('department_id').addEventListener('change', function() {
            const departmentId = this.value;
            const optionSelect = document.getElementById('option_id');
            
            // Clear options
            optionSelect.innerHTML = '<option value="">Select Option</option>';
            
            if (departmentId) {
                fetch(`/api/departments/${departmentId}/options`)
                    .then(response => response.json())
                    .then(data => {
                        data.forEach(option => {
                            const optionElement = document.createElement('option');
                            optionElement.value = option.id;
                            optionElement.textContent = option.name;
                            optionSelect.appendChild(optionElement);
                        });
                    });
            }
        });
    </script>
</x-guest-layout>