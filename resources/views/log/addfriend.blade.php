<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    {{-- Version 2 --}}
       
    {{-- version 1 --}}
    <div class="container mx-auto px-4 py-6 flex ">
        <div class="w-3/4">
          <div class="mb-4">
            <h2 class="text-xl font-bold mb-4">Friends</h2>
            <div class="flex items-center mb-4">
                <form class="w-full">
                    <input type="search" name="search" class="form-control px-3 py-3 w-full border rounded border-gray-300" placeholder="Search..." value="">
                </form>
            </div>

            <div class="bg-white shadow-md rounded-lg flex justify-between items-center p-4 mb-4">
                <ul class="space-y-4">
                    <h4 class="text-xl font-bold mb-4">Add Friend</h4>
                    @foreach($addFriends as $friend)
                    <li class="bg-gray-100 p-4 rounded-lg shadow">
                        <a href="{{ route('log.frienddetails', $friend->id) }}" class="text-blue-500 hover:underline">
                            {{ $friend->name }}
                        </a>
                        <p>Total Votes: {{$friend->totalVotes}}</p>
                        <form method="POST" class="flex space-x-4 mt-2">
                            @csrf
                            <input type="hidden" id="friend_Id" name="friend_Id" value="{{ $friend->id }}">
                            <input type="hidden" id="user_Id" name="user_Id" value="{{Auth::id()}}">                     
                            <x-addfriend-button url="{{ route('log.addfriend') }}" class="content-center justify-center" >
                                Add friend
                            </x-addfriend-button>
                        </form>
                    </li>
                    @endforeach
                </ul>
                
            </div>


            <div class="bg-white shadow-md rounded-lg flex justify-between items-center p-4">
                <ul class="space-y-4">
                    <h4 class="text-xl font-bold mb-4">Friend requested</h4>
                    @foreach($friendPending as $friend)
                    <li class="bg-gray-100 p-4 rounded-lg shadow">
                        <a href="{{ route('log.frienddetails', $friend->id) }}" class="text-blue-500 hover:underline">
                            {{ $friend->name }}
                        </a>
                        <p>Total Votes: {{$friend->totalVotes}}</p>
                        <form method="post" class="flex space-x-4 mt-2" action="{{ route('acceptfriend', $friend->id) }}">
                            @csrf
                            @method('PUT')
                            <input type="hidden" id="friend_Id" name="friend_Id" value="{{ $friend->id }}">
                            <input type="hidden" id="user_Id" name="user_Id" value="{{Auth::id()}}"> 
                            <x-accept-button class="content-center justify-center" url="{{ route('log.addfriend') }}">
                                Accept
                            </x-accept-button>
                        </from>
                        <form method="post" class="flex space-x-4 mt-2" action="{{ route('declinefriend', $friend->id) }}">
                            @csrf
                            @method('PUT')
                            <input type="hidden" id="friend_Id" name="friend_Id" value="{{ $friend->id }}">
                            <input type="hidden" id="user_Id" name="user_Id" value="{{Auth::id()}}"> 
                            <x-decline-button class="content-center justify-center" url="{{ route('log.addfriend') }}">
                                Decline
                            </x-decline-button>
                        </form>
                    </li>
                    @endforeach
                </ul>
                
            </div>


        </div>      
            <div class="bg-white shadow-md rounded-lg overflow-x-auto p-4 mb-4">
                <h4 class="text-xl font-bold mb-4">My Friends</h4>
                <table class="w-full sm:w-auto">
                    <thead>
                        <tr>
                            <th class="py-2 px-6 bg-gray-200 text-left">My Friends</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($friendAccepted as $friend)
                        <tr class="border-t">
                            <td class="py-2 px-6 bg-gray-100">
                                <a href="{{ route('log.frienddetails', $friend->id) }}">{{ $friend->name }}</a>
                                <p>Total Votes: {{$friend->totalVotes}}</p>
                            </td>                            
                        </tr>
                        @endforeach
                        @if($acceptRequestFriends->isNotEmpty())
                            @foreach ($acceptRequestFriends as $friend)
                            <tr class="border-t">
                                <td class="py-2 px-6 bg-gray-100">
                                    <a href="{{ route('log.frienddetails', $friend->id) }}">{{ $friend->name }}</a>
                                    <p>Total Votes: {{$friend->totalVotes}}</p>
                                </td>                            
                            </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="bg-white shadow-md rounded-lg overflow-x-auto p-4 mb-4">
                <h4 class="text-xl font-bold mb-4">Pending Friends</h4>
                <table class="w-full sm:w-auto">
                    <thead>
                        <tr>
                            <th class="py-2 px-6 bg-gray-200 text-left">Waiting to Confirm</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pendingRequestFriends as $friend)
                        <tr class="border-t">
                            <td class="py-2 px-6 bg-gray-100">
                                <a href="{{ route('log.frienddetails', $friend->id) }}">{{ $friend->name }}</a>
                                <p>Total Votes: {{$friend->totalVotes}}</p>
                            </td>                            
                        </tr>
                        @endforeach
                        
                    </tbody>
                </table>
            </div>

        </div>

        <div class="w-1/4 ml-6 py-14">
            <h2 class="text-2xl font-bold mb-4">Rankings</h2>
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
