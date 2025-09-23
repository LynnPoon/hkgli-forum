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
            <h2 class="text-2xl font-bold mb-4">Thread</h2>
            <div class="bg-white shadow-md rounded-lg p-6 mb-4">
                <h2 class="text-2xl font-bold mb-4">{{ $hkgliforum->thread }}</h2>
                <p class="text-gray-500 text-sm">Posted by {{ $hkgliforum->user->name }} on {{ $hkgliforum->created_at->format('M d, Y \a\t h:i A') }}</p>
                <div class="prose">
                    {!! $hkgliforum->post !!}
                </div>
                <div>
                    @php 
                        $userlike = $forumuserlikes->firstWhere('hkgliforum_Id', $hkgliforum->id);
                    @endphp
                    <div class="flex space-x-2">
                      <form method="POST" action="{{route('like.thread', $hkgliforum->id)}}">
                          @csrf
                          @if(!$userlike)
                              <x-greylike-button url="{{ route('userthread', $hkgliforum->id) }}">
                                  {{$hkgliforum->votes}}
                              </x-greylike-button>
                          @elseif($userlike->likestatus == 1)
                              <x-like-button url="{{ route('userthread', $hkgliforum->id) }}">
                                  {{$hkgliforum->votes}}
                              </x-like-button>
                          @else
                              <x-greylike-button url="{{ route('userthread', $hkgliforum->id) }}">
                                  {{$hkgliforum->votes}}
                              </x-greylike-button>
                          @endif
                      </form>
                      <form method="POST" action="{{route('dislike.thread', $hkgliforum->id)}}">
                          @csrf
                          @if(!$userlike)
                              <x-greydislike-button url="{{ route('userthread', $hkgliforum->id) }}">
                                  {{$hkgliforum->downs}}
                              </x-greydislike-button>
                          @elseif ($userlike->likestatus == -1)
                              <x-dislike-button url="{{ route('userthread', $hkgliforum->id) }}">
                                  {{$hkgliforum->downs}}
                              </x-dislike-button>
                          @else
                              <x-greydislike-button url="{{ route('userthread', $hkgliforum->id) }}">
                                  {{$hkgliforum->downs}}
                              </x-greydislike-button>
                          @endif
                      </form>
                    </div>
                </div>
                <a href="{{ route('allthread')}}" class="text-blue-500 hover:underline">Back to all threads</a>
            </div>

            <div class="bg-white shadow-md rounded-lg p-6">
                <h3 class="text-xl font-bold mb-4">Add a comment</h3>
                <form action="{{ route('userthread.id', $hkgliforum->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="hkgliforum_Id" value="{{ $hkgliforum->id }}">
                    <div class="prose">
                        <label for="comment" class="block text-gray-700">Content</label>
                        <textarea id="comment" name="comment" rows="4" class="w-full p-2 border rounded-lg focus:outline-none focus:ring" placeholder="Your comment..."></textarea>
                    </div>
                    <div class="flex justify-end mt-4">
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Publish</button>
                    </div>
                </form>
            </div>


        </div>

        <div class="w-full ml-6 px-4 py-12">
            <div class="bg-white shadow-md rounded-lg p-6 mb-4">
                <h3 class="text-xl font-bold mb-4">Comments</h3>

                @foreach ($comments as $comment)
                    <div class="border-t border-gray-200 pt-4 mt-4">
                        <p class="text-gray-700">{!! $comment->comment !!}</p>
                        @php 
                            $commentlike = $commentuserlikes->firstWhere('comment_Id', $comment->id);
                        @endphp
                        <div class="flex space-x-2">
                          <form method="POST" action="{{route('like.comment', $comment->id)}}">
                              @csrf
                              @if(!$commentlike)
                                  <x-greylike-button url="{{ route('userthread', $hkgliforum->id) }}">
                                      {{$comment->votes}}
                                  </x-greylike-button>
                              @elseif($commentlike->likestatus == 1)
                                  <x-like-button url="{{ route('userthread', $hkgliforum->id) }}">
                                      {{$comment->votes}}
                                  </x-like-button>
                              @else
                                  <x-greylike-button url="{{ route('userthread', $hkgliforum->id) }}">
                                      {{$comment->votes}}
                                  </x-greylike-button>
                              @endif
                          </form>
                          <form method="POST" action="{{route('dislike.comment', $comment->id)}}">
                              @csrf
                              @if(!$commentlike)
                                  <x-greydislike-button url="{{ route('userthread', $hkgliforum->id) }}">
                                      {{$comment->downs}}
                                  </x-greydislike-button>
                              @elseif($commentlike->likestatus == -1)
                                  <x-dislike-button url="{{ route('userthread', $hkgliforum->id) }}">
                                      {{$comment->downs}}
                                  </x-dislike-button>
                              @else
                                  <x-greydislike-button url="{{ route('userthread', $hkgliforum->id) }}">
                                      {{$comment->downs}}
                                  </x-greydislike-button>
                              @endif
                          </form>
                        </div>
                        <p class="text-gray-500 text-sm">Posted by {{ $comment->user->name }} on {{ $comment->created_at->format('M d, Y \a\t h:i A') }}</p>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</x-app-layout>
