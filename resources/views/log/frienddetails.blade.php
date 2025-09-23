<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    {{-- Version 2 --}}
       
    {{-- version 1 --}}
    <div class="container mx-auto px-4 py-6 flex">
        <div class="w-3/4">
            <div class="mb-4">
              <h2 class="text-xl font-bold mb-4">{{$user->name}} Threads</h2>
              <div class="flex justify-between items-center">
                  <div class="flex items-center space-x-4">
                      <form method="GET" class="flex items-center space-x-2">
                          <select name="category_id" onchange="this.form.submit()" class="border rounded border-gray-300">
                              <option value="0" {{ $categoryId == '0' ? 'selected' : '' }}>All Categories</option>
                              @foreach ($categories as $category)
                                  <option value="{{ $category->id }}" {{ $categoryId == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                              @endforeach
                          </select>
                      </form>
                  </div>
                  <div class="flex items-center space-x-4 w-2/4">
                    <form class="w-full">
                        <input type="search" name="search" class="form-control px-3 py-3 w-full border rounded border-gray-300" placeholder="Search..." value="">
                    </form>
                  </div>
                  <div>
                        
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rounded-md shadow-sm hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <!-- Back Icon -->
                        <svg class="w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none">
                            <path d="M12.29 8.71001L9.70001 11.3C9.6073 11.3925 9.53376 11.5024 9.48357 11.6234C9.43339 11.7444 9.40756 11.874 9.40756 12.005C9.40756 12.136 9.43339 12.2657 9.48357 12.3866C9.53376 12.5076 9.6073 12.6175 9.70001 12.71L12.29 15.3C12.92 15.93 14 15.48 14 14.59V9.41001C14 8.52001 12.92 8.08001 12.29 8.71001Z" fill="#FFFFFF"/>
                        </svg>
                        Back to My Thread
                    </a>
                  </div>
              </div>
          </div>         
            <div class="bg-white shadow-md rounded-lg overflow-x-auto">
                <table class="w-full sm:w-auto bg-white">
                    <thead>
                        <tr>
                            <th class="py-2 px-6 bg-gray-200 text-gray-600 text-left">Thread</th>
                            <th class="py-2 px-6 bg-gray-200 text-gray-600 text-left">Category</th>
                            <th class="py-2 px-6 bg-gray-200 text-gray-600 text-left">Author</th>
                            <th class="py-2 px-6 bg-gray-200 text-gray-600 text-left">Views</th>
                            <th class="py-2 px-6 bg-gray-200 text-gray-600 text-left">Replies</th>
                            <th class="py-2 px-6 bg-gray-200 text-gray-600 text-left">Votes</th>
                            <th class="py-2 px-6 bg-gray-200 text-gray-600 text-left">Last Post</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($hkgliforums as $forum)
                        <tr class="border-t">
                            <td class="py-2 px-6">
                                <a href="{{ route('userthread', $forum->id)}}" class="text-blue-500 hover:underline">{{$forum->thread}}</a>
                                <div class="flex items-center space-x-2">
                                    <x-comment-button class="content-center justify-center" url="{{ route('userthread', $forum->id) }}">
                                        Reply
                                    </x-comment-button>  
                                </div>
                            </td>
                        <td class="py-2 px-6">{{$forum->category->name}}</td> 
                        <td class="py-2 px-6">{{$forum->user->name}}</td>
                        <td class="py-2 px-6">{{$forum->views}}</td>
                        <td class="py-2 px-6">{{$forum->replies}}</td>
                        <td class="py-2 px-6">
                            @php 
                                $userlike = $forumuserlikes->firstWhere('hkgliforum_Id', $forum->id);
                            @endphp
                            <form method="POST" action="{{route('like.thread', $forum->id)}}">
                                @csrf
                                @if(!$userlike)
                                    <x-greylike-button url="{{ route('dashboard') }}">
                                        {{$forum->votes}}
                                    </x-greylike-button>
                                @elseif($userlike->likestatus == 1)
                                    <x-like-button url="{{ route('dashboard') }}">
                                        {{$forum->votes}}
                                    </x-like-button>
                                @else
                                    <x-greylike-button url="{{ route('dashboard') }}">
                                        {{$forum->votes}}
                                    </x-greylike-button>
                                @endif
                            </form>
                            <form method="POST" action="{{route('dislike.thread', $forum->id)}}">
                                @csrf
                                @if(!$userlike)
                                    <x-greydislike-button url="{{ route('dashboard') }}">
                                        {{$forum->downs}}
                                    </x-greydislike-button>
                                @elseif ($userlike->likestatus == -1)
                                    <x-dislike-button url="{{ route('dashboard') }}">
                                        {{$forum->downs}}
                                    </x-dislike-button>
                                @else
                                    <x-greydislike-button url="{{ route('dashboard') }}">
                                        {{$forum->downs}}
                                    </x-greydislike-button>
                                @endif
                            </form>
                            
                        </td>
                        <td class="py-2 px-6">{{$forum->updated_at}}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="w-1/4 ml-6 py-14">
            <h2 class="text-2xl font-bold mb-4">My Rankings</h2>
            <div class="bg-white shadow-md rounded-lg p-4 mb-4">
                <h3 class="text-xl font-bold mb-4">My Profile</h3>
                <ul>
                    <li class="mb-2 text-xl">
                        {{$user->name}}
                    </li>
                    <li class="mb-2">
                        Number of Posts: {{$userforums->Count()}}
                    </li>
                    <li class="mb-2">
                        Number of Votes: {{$user->totalVotes}}
                    </li>
                    <li class="mb-2">
                        Register Date: {{$user->created_at->format('M d, Y \a\t h:i A')}}
                    </li>
                    <li class="mb-2">
                        <x-upgrade-button url="{{ route('dashboard') }}">
                            Premium Members
                        </x-upgrade-button>
                    </li>
                </ul>
            </div>

            <div class="bg-white shadow-md rounded-lg p-4 mb-4">
                <h3 class="text-xl font-bold mb-4">Top Voted</h3>
                <ul>
                    @foreach ($topVotedThreads as $thread)
                    <li class="mb-2">
                        <a href="{{ route('userthread', $thread->id)}}" class="text-blue-500 hover:underline">
                            {{ $thread->thread }}
                        </a>
                         - 
                         {{ $thread->votes }}
                          votes
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-white shadow-md rounded-lg p-4 mb-4">
                <h3 class="text-xl font-bold mb-4">Hottest</h3>
                <ul>
                    @foreach ($topRepliesThreads as $thread)
                    <li class="mb-2">
                        <a href="{{ route('userthread', $thread->id)}}" class="text-blue-500 hover:underline">
                            {{ $thread->thread }}
                        </a>
                         - 
                         {{ $thread->replies }}
                          replies
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-white shadow-md rounded-lg p-4 mb-4">
                <h3 class="text-xl font-bold mb-4">Most Viewed</h3>
                <ul>
                    @foreach ($topViewsThreads as $thread)
                    <li class="mb-2">
                        <a href="{{ route('userthread', $thread->id)}}" class="text-blue-500 hover:underline">
                            {{  $thread->thread }}
                        </a>
                         - 
                         {{ $thread->views }}
                          views
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-white shadow-md rounded-lg p-4 mb-4">
                <h3 class="text-xl font-bold mb-4">Top Voting Members</h3>
                <ul>
                    @foreach ($topVotedMembers as $user)
                    <li class="mb-2">
                        <a href="{{ route('log.frienddetails', $user->id)}}" class="text-blue-500 hover:underline">
                            {{ $user->name }}
                        </a>
                          Total Votes
                          - 
                          {{ $user->totalVotes }}
                        </li>
                    @endforeach
                </ul>
            </div>

        </div>
    </div>
</x-app-layout>
