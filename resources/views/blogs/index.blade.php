<x-guest-layout>
    <div class="p-8">
        <div class="mb-6">
            <a href="{{ route('blogs.create')}}" class="">Create Blog</a>
            

<div class="relative overflow-x-auto bg-neutral-primary shadow-xs rounded-base border border-default">
    <table class="w-full text-sm text-left rtl:text-right text-body">
        <thead class="text-sm text-body border-b border-default">
            <tr>
                <th scope="col" class="px-6 py-3 bg-neutral-secondary-soft font-medium">
                    ID
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Image
                </th>
                <th scope="col" class="px-6 py-3 bg-neutral-secondary-soft font-medium">
                    Title
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Content
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach($blogs as $blog)
            <tr class="border-b border-default">
                <img class="" src="{{asset('images/'.$blog->image)}}" alt="{{$blog->title}}" class="w full">
                <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap bg-neutral-secondary-soft">
                    {{$blog->id}}
                </th>
                <td class="px-6 py-4">
                    {{$blog->title}}
                </td>
                <td class="px-6 py-4 bg-neutral-secondary-soft">
                    {{$blog->content}}
                </td>
                <td class="px-6 py-4 flex gap-2 ">
                    <a href="{{ route('blogs.edit', $blog->id) }}" class="border border-blue-600 p-2 rounded-lg bg-blue-600 text-white">Edit</a>
                    <form action="{{ route('blogs.destroy', $blog->id) }}" method=POST >
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="border border-red-600 p-2 rounded-lg bg-red-600 text-white">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

        </div>
    </div>
</x-guest-lay>