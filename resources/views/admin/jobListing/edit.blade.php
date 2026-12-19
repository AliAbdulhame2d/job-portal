<x-admin-layout>
    <x-slot name="header">
        {{ __('Edit Job Listing') }}
    </x-slot>

    <x-admin.form.card>
        <form action="{{ route('admin.joblistings.update', $joblisting) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <x-admin.form.field>
                <x-admin.form.lable for="title">Title</x-admin.form.lable>
                <x-admin.form.input
                    name="title"
                    id="title"
                    type="text"
                    value="{{ old('title', $joblisting->title) }}"
                />
                <x-admin.form.error name="title"></x-admin.form.error>
            </x-admin.form.field>

            <x-admin.form.field>
                <x-admin.form.lable for="company_id">Company</x-admin.form.lable>
                <x-admin.form.select name="company_id" id="company_id">
                    <option value="">Select a company</option>
                    @foreach ($companies as $company)
                        <option
                            value="{{ $company->id }}"
                            @selected(old('company_id', $joblisting->company_id) == $company->id)
                        >
                            {{ $company->name }}
                        </option>
                    @endforeach
                </x-admin.form.select>
                <x-admin.form.error name="company_id"></x-admin.form.error>
            </x-admin.form.field>

            <x-admin.form.field>
                <x-admin.form.lable for="type">Type</x-admin.form.lable>
                <x-admin.form.select name="type" id="type">
                    <option value="">Select a type</option>
                    @foreach (['Full-time', 'Part-time', 'Remote', 'Hybrid', 'Internship'] as $type)
                        <option
                            value="{{ $type }}"
                            @selected(old('type', $joblisting->type) == $type)
                        >
                            {{ $type }}
                        </option>
                    @endforeach
                </x-admin.form.select>
                <x-admin.form.error name="type"></x-admin.form.error>
            </x-admin.form.field>

            <x-admin.form.field>
                <x-admin.form.lable for="salary">Salary</x-admin.form.lable>
                <x-admin.form.input
                    name="salary"
                    id="salary"
                    type="number"
                    step="0.01"
                    value="{{ old('salary', $joblisting->salary) }}"
                />
                <x-admin.form.error name="salary"></x-admin.form.error>
            </x-admin.form.field>

            <x-admin.form.field>
                <x-admin.form.lable for="is_active">Is Active?</x-admin.form.lable>
                <x-admin.form.select name="is_active" id="is_active">
                    <option value="1" @selected(old('is_active', $joblisting->is_active) == 1)>Active</option>
                    <option value="0" @selected(old('is_active', $joblisting->is_active) == 0)>Inactive</option>
                </x-admin.form.select>
                <x-admin.form.error name="is_active"></x-admin.form.error>
            </x-admin.form.field>

            <x-admin.form.field>
                <x-admin.form.lable for="description">Description</x-admin.form.lable>
                <x-admin.form.textarea name="description" id="description">{{ old('description', $joblisting->description) }}</x-admin.form.textarea>
                <x-admin.form.error name="description"></x-admin.form.error>
            </x-admin.form.field>

            <x-admin.button type="submit" variant="primary">
                Update
            </x-admin.button>
        </form>
    </x-admin.form.card>
</x-admin-layout>
