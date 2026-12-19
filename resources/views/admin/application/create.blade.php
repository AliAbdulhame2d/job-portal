<x-admin-layout>
    <x-slot name="header">
        {{__('Create Application')}} 
     </x-slot>
 
     <x-admin.form.card>
        <form action="{{route('admin.applications.store')}}" method="POST" enctype="multipart/form-data">
            @csrf

            <x-admin.form.field>
                <x-admin.form.lable for="user_id">User</x-admin.form.lable>
                <x-admin.form.select name="user_id" id="user_id">
                    <option value="">Select User</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </x-admin.form.select>
                <x-admin.form.error name="user_id"></x-admin.form.error>
            </x-admin.form.field>

            <x-admin.form.field>
                <x-admin.form.lable for="cv">CV</x-admin.form.lable>
                <input name="cv" id="cv" type="file" :value="(old('cv'))">
                <x-admin.form.error name="cv"></x-admin.form.error>
            </x-admin.form.field>

            <x-admin.form.field>
                <x-admin.form.lable for="job_listing_id">Job Listing</x-admin.form.lable>
                <x-admin.form.select name="job_listing_id" id="job_listing_id">
                    <option value="">Select Job Listing</option>
                    @foreach ($joblistings as $joblisting)
                        <option value="{{ $joblisting->id }}" {{ old('job_listing_id') == $joblisting->id ? 'selected' : '' }}>
                            {{ $joblisting->title }}
                        </option>
                    @endforeach
                </x-admin.form.select>
                <x-admin.form.error name="job_listing_id"></x-admin.form.error>
            </x-admin.form.field>


            <x-admin.form.field>
                <x-admin.form.lable for="status">Status</x-admin.form.lable>
                <x-admin.form.select name="status" id="status">
                    <option value="">Select Status</option>
                    @foreach(['pending', 'reviewing', 'accepted', 'rejected'] as $status))
                    <option value='{{$status}}' {{ old('status') == $status ? 'selected' : '' }}>
                        {{ ucfirst($status) }}
                    </option>
                    @endforeach
                </x-admin.form.select>
                <x-admin.form.error name="job_listing_id"></x-admin.form.error>
            </x-admin.form.field>


            <x-admin.form.field>
                <x-admin.form.lable for="cover_letter">Cover Letter</x-admin.form.lable>
                <x-admin.form.textarea name="cover_letter" id="cover_letter" :value="(old('cover_letter'))"></x-admin.form.textarea>
                <x-admin.form.error name="cover_letter"></x-admin.form.error>
            </x-admin.form.field>

            <x-admin.button type="submit" variant="primary">
                <svg class="h-7 w-7 fill-white mr-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><!--!Font Awesome Free v7.3.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.--><path d="M160 144C151.2 144 144 151.2 144 160L144 480C144 488.8 151.2 496 160 496L480 496C488.8 496 496 488.8 496 480L496 237.3C496 233.1 494.3 229 491.3 226L416 150.6L416 240C416 257.7 401.7 272 384 272L224 272C206.3 272 192 257.7 192 240L192 144L160 144zM240 144L240 224L368 224L368 144L240 144zM96 160C96 124.7 124.7 96 160 96L402.7 96C419.7 96 436 102.7 448 114.7L525.3 192C537.3 204 544 220.3 544 237.3L544 480C544 515.3 515.3 544 480 544L160 544C124.7 544 96 515.3 96 480L96 160zM256 384C256 348.7 284.7 320 320 320C355.3 320 384 348.7 384 384C384 419.3 355.3 448 320 448C284.7 448 256 419.3 256 384z"/></svg>
                Save
            </x-admin.button>
        </form>
     </x-admin.form.card>

     </div>
</x-admin-layout>