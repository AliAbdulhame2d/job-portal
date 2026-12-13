<x-admin-layout>
    <x-slot name="header">
        {{ __('Job Listings Page') }}
    </x-slot>

    <x-admin.link
        :href="route('admin.joblistings.create')"
        variant="primary"
        class="mb-3"
    >
        Add Job Listing +
    </x-admin.link>

    <x-admin.table.table>
        <x-admin.table.thead>
            <x-admin.table.tr>
                <x-admin.table.th>Title</x-admin.table.th>
                <x-admin.table.th>Company</x-admin.table.th>
                <x-admin.table.th>Type</x-admin.table.th>
                <x-admin.table.th>Salary</x-admin.table.th>
                <x-admin.table.th>Is Active ?</x-admin.table.th>
                <x-admin.table.th>Applications</x-admin.table.th>
                <x-admin.table.th>Actions</x-admin.table.th>
            </x-admin.table.tr>
        </x-admin.table.thead>

        <x-admin.table.tbody>
            @forelse ($jobListings as $jobListing)
                <x-admin.table.tr>
                    <x-admin.table.td>{{ $jobListing->title }}</x-admin.table.td>
                    <x-admin.table.td>
                        {{ $jobListing->company?->name ?? 'No company' }}
                    </x-admin.table.td>
                    <x-admin.table.td>{{ $jobListing->type }}</x-admin.table.td>
                    <x-admin.table.td>
                        {{ number_format($jobListing->salary, 2) }}
                    </x-admin.table.td>
                    <x-admin.table.td>
                        {{ $jobListing->is_active ? 'Active' : 'Inactive' }}
                    </x-admin.table.td>
                    <x-admin.table.td>
                     {{ $jobListing->applications_count }}
                    </x-admin.table.td>
                    <x-admin.table.td>
                        <x-admin.link
                            :href="route('admin.joblistings.edit', $jobListing)"
                            variant="warning"
                            class="px-6"
                        >
                            Edit
                        </x-admin.link>

                        <form
                            method="POST"
                            action="{{ route('admin.joblistings.destroy', $jobListing) }}"
                            class="inline-block mt-1"
                        >
                            @csrf
                            @method('DELETE')
                            <x-admin.button
                                type="submit"
                                variant="danger"
                                onclick="return confirm('Are you sure you want to delete this job listing?')"
                            >
                                Delete
                            </x-admin.button>
                        </form>
                    </x-admin.table.td>
                </x-admin.table.tr>
            @empty
                <x-admin.table.tr>
                    <x-admin.table.td colspan="7">
                        No job listings found.
                    </x-admin.table.td>
                </x-admin.table.tr>
            @endforelse
        </x-admin.table.tbody>
    </x-admin.table.table>
</x-admin-layout>
