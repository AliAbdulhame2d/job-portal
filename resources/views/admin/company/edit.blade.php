<x-admin-layout>
    <x-slot name="header">
        {{ __('Edit Company') }}
    </x-slot>

    <x-admin.form.card>
        <form action="{{ route('admin.companies.update', $company) }}" method="POST">
            @csrf
            @method('PUT')

            <x-admin.form.field>
                <x-admin.form.lable for="name">Company Name</x-admin.form.lable>
                <x-admin.form.input
                    name="name"
                    id="name"
                    type="text"
                    value="{{ old('name', $company->name) }}"
                />
                <x-admin.form.error name="name"></x-admin.form.error>
            </x-admin.form.field>

            <x-admin.form.field>
                <x-admin.form.lable for="user_id">Owner</x-admin.form.lable>
                <x-admin.form.select name="user_id" id="user_id">
                    <option value="">Select a user</option>
                    @foreach ($users as $user)
                        <option
                            value="{{ $user->id }}"
                            @selected(old('user_id', $company->user_id) == $user->id)
                        >
                            {{ $user->name }}
                        </option>
                    @endforeach
                </x-admin.form.select>
                <x-admin.form.error name="user_id"></x-admin.form.error>
            </x-admin.form.field>

            <x-admin.form.field>
                <x-admin.form.lable for="location">Location</x-admin.form.lable>
                <x-admin.form.input
                    name="location"
                    id="location"
                    type="text"
                    value="{{ old('location', $company->location) }}"
                />
                <x-admin.form.error name="location"></x-admin.form.error>
            </x-admin.form.field>

            <x-admin.form.field>
                <x-admin.form.lable for="phone">Phone</x-admin.form.lable>
                <x-admin.form.input
                    name="phone"
                    id="phone"
                    type="tel"
                    value="{{ old('phone', $company->phone) }}"
                />
                <x-admin.form.error name="phone"></x-admin.form.error>
            </x-admin.form.field>

            <x-admin.form.field>
                <x-admin.form.lable for="email">Email</x-admin.form.lable>
                <x-admin.form.input
                    name="email"
                    id="email"
                    type="email"
                    value="{{ old('email', $company->email) }}"
                />
                <x-admin.form.error name="email"></x-admin.form.error>
            </x-admin.form.field>

            <x-admin.form.field>
                <x-admin.form.lable for="website">Website</x-admin.form.lable>
                <x-admin.form.input
                    name="website"
                    id="website"
                    type="url"
                    value="{{ old('website', $company->website) }}"
                />
                <x-admin.form.error name="website"></x-admin.form.error>
            </x-admin.form.field>

            <x-admin.form.field>
                <x-admin.form.lable for="description">Description</x-admin.form.lable>
                <x-admin.form.textarea name="description" id="description">{{ old('description', $company->description) }}</x-admin.form.textarea>
                <x-admin.form.error name="description"></x-admin.form.error>
            </x-admin.form.field>

            <x-admin.button type="submit" variant="primary">
                Update
            </x-admin.button>
        </form>
    </x-admin.form.card>
</x-admin-layout>
