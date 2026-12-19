
<x-admin-layout>
   <x-slot name="header">
        {{__('Application Page')}}  
    </x-slot>
         <x-admin.link :href="route('admin.applications.create')" variant="primary" class="mb-3">Add Application +</x-admin.link>
   
         <x-admin.table.table>
            <x-admin.table.thead>
                <x-admin.table.tr>
                    <x-admin.table.th>Application ID</x-admin.table.th>
                    <x-admin.table.th>User</x-admin.table.th>
                    <x-admin.table.th>Job Listing</x-admin.table.th>
                    <x-admin.table.th>CV</x-admin.table.th>
                    <x-admin.table.th>Cover letter</x-admin.table.th>
                    <x-admin.table.th>Status</x-admin.table.th>
                    <x-admin.table.th>Actions</x-admin.table.th>
                </x-admin.table.tr>
            </x-admin.table.thead>

            <x-admin.table.tbody>
                @foreach($applications as $application)
                <x-admin.table.tr> 
                    <x-admin.table.td>{{$application->id}}</x-admin.table.td>
                    <x-admin.table.td>{{$application->user->name}}</x-admin.table.td>
                    <x-admin.table.td>{{$application->jobListing->title}}</x-admin.table.td>
                    <x-admin.table.td>{{$application->cv}}</x-admin.table.td>
                    <x-admin.table.td><div class="max-h-24 md:min-w-[350px] overflow-y-auto whitespace-normal break-words">{{$application->cover_letter}}</div></x-admin.table.td>
                    <x-admin.table.td>{{$application->status}}</x-admin.table.td>
                    
                    <x-admin.table.td>
                        <x-admin.link :href="route('admin.applications.edit', $application)" variant="warning" class="px-6">Edit</x-admin.link>
                       <form method="POST" action="{{route('admin.applications.destroy', $application)}}" class="inline-block mt-1">
                            @method('DELETE')
                            @csrf
                            <x-admin.button type="submit" variant="danger" onclick="return confirm('Are you sure to delete this application?')">Delete</x-admin.button>
                       </form>
                    </x-admin.table.td>
                </x-admin.table.tr>
                @endforeach

            </x-admin.table.tbody>
        </x-admin.table.table>

</x-admin-layout>