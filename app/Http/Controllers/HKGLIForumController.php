<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Commentuserlike;
use App\Models\Forumuserlike;
use App\Models\Friend;
use App\Models\Hkgliforum;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HkgliforumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $categoryId = $request->category_id;

        $this->updateNumberReplies();
        $this->countLikeThread();
        $this->countDIslikeThread();
        $this->countLikeComment();
        $this->countDIslikeComment();
        $this->updateUserVotes();

        if (!isset($_GET["search"])){
            if ($categoryId == 0){
                $hkgliforums = Hkgliforum::orderBy('created_at','desc')->with('category','user')->get();
            }
            else {
                $hkgliforums = Hkgliforum::where('category_id', $categoryId)->orderBy('created_at','desc')->with('category','user')->get();
            }
        }
        else {
            $search = $_GET["search"];
            $hkgliforums = Hkgliforum::where('thread', 'LIKE', '%'.$search.'%')
            ->orderBy('created_at','desc')->with('category','user')->get();
        }


        $categories = Category::all();

        $topVotedThreads = Hkgliforum::orderBy('votes','desc')->take(1)->get();
        $topRepliesThreads = Hkgliforum::orderBy('replies','desc')->take(1)->get();
        $topViewsThreads = Hkgliforum::orderBy('views','desc')->take(1)->get();

        $topVotedMembers = User::orderBy('totalVotes', 'desc')->take(3)->get();

        return view('welcome', compact('categoryId', 'hkgliforums', 'categories','topVotedThreads','topRepliesThreads','topViewsThreads', 'topVotedMembers'));
    }


    public function allindex(Request $request)
    {
        $categoryId = $request->category_id;

        if (!isset($_GET["search"])){
            if ($categoryId == 0){
                $hkgliforums = Hkgliforum::orderBy('created_at','desc')->with('category','user')->get();
            }
            else {
                $hkgliforums = Hkgliforum::where('category_id', $categoryId)->orderBy('created_at','desc')->with('category','user')->get();
            }
        }
        else {
            $search = $_GET["search"];
            $hkgliforums = Hkgliforum::where('thread', 'LIKE', '%'.$search.'%')
            ->orderBy('created_at','desc')->with('category','user')->get();
        }

        $categories = Category::all();

        $forumuserlikes = Forumuserlike::where('user_Id', Auth::id())->get();

        $topVotedThreads = Hkgliforum::orderBy('votes','desc')->take(1)->get();
        $topRepliesThreads = Hkgliforum::orderBy('replies','desc')->take(1)->get();
        $topViewsThreads = Hkgliforum::orderBy('views','desc')->take(1)->get();

        $topVotedMembers = User::orderBy('totalVotes', 'desc')->take(3)->get();

        return view('log.allthread', compact('categoryId', 'hkgliforums', 'categories', 'forumuserlikes', 'topVotedThreads','topRepliesThreads','topViewsThreads', 'topVotedMembers'));
    }


    public function userindex(Request $request)
    {
        $categoryId = $request->category_id;
        $user = Auth::user();

        $userforums = Hkgliforum::where('user_Id', Auth::id())->get();

        
        if (!isset($_GET["search"])){
            if ($categoryId == 0){
                $hkgliforums = Hkgliforum::where('user_Id', Auth::id())->orderBy('created_at','desc')->get();
            }
            else {
                $hkgliforums = Hkgliforum::where('user_Id', Auth::id())->where('category_id', $categoryId)->orderBy('created_at','desc')->get();
            }
        }
        else {
            $search = $_GET["search"];
            $hkgliforums = Hkgliforum::where('user_Id', Auth::id())
            ->where('thread', 'LIKE', '%'.$search.'%')
            ->orderBy('created_at','desc')->with('category','user')->get();
        }

        $categories = Category::all();

        $forumuserlikes = Forumuserlike::where('user_Id', Auth::id())->get();


        $topVotedThreads = Hkgliforum::where('user_Id', Auth::id())->orderBy('votes','desc')->take(1)->get();
        $topRepliesThreads = Hkgliforum::where('user_Id', Auth::id())->orderBy('replies','desc')->take(1)->get();
        $topViewsThreads = Hkgliforum::where('user_Id', Auth::id())->orderBy('views','desc')->take(1)->get();

        $topVotedMembers = User::orderBy('totalVotes', 'desc')->take(3)->get();


        return view('log.dashboard', compact('categoryId', 'user', 'userforums', 'hkgliforums', 'categories', 'forumuserlikes', 'topVotedThreads','topRepliesThreads','topViewsThreads', 'topVotedMembers'));
    }

    
    public function fdindex(Request $request) {
        $userId = Auth::id();
        
        $acceptedFriends = Friend::where('user_Id', $userId)->where('status','accepted')->get();
        $pendingFriends = Friend::where('user_Id', $userId)->where('status','pending')->get();
        $declinedFriends = Friend::where('user_Id', $userId)->where('status','declined')->get();

        $requestFriendsAccept = Friend::where('friend_Id', $userId)->where('status','accepted')->get();
        $requestFriendsPending = Friend::where('friend_Id', $userId)->where('status','pending')->get();
        $requestFriendsDeclined = Friend::where('friend_Id', $userId)->where('status','declined')->get();

        $acceptedFriendIds = $acceptedFriends->pluck('friend_Id');
        $pendingFriendIds = $pendingFriends->pluck('friend_Id');
        $declinedFriendIds = $declinedFriends->pluck('friend_Id');
        
        $requestFriendAcceptIds = $requestFriendsAccept->pluck('user_Id');
        $requestFriendPendingIds = $requestFriendsPending->pluck('user_Id');
        $requestFriendDeclinedIds = $requestFriendsDeclined->pluck('user_Id');


        $allFriendIds = $acceptedFriendIds->merge($pendingFriendIds)->merge($declinedFriendIds)->merge($requestFriendAcceptIds)->merge($requestFriendPendingIds)->merge($requestFriendDeclinedIds)->toArray();
        $allFriendIds[] = $userId;


        $friendAccepted = User::wherein('id', $acceptedFriendIds)->get();
        $friendPending = User::wherein('id', $pendingFriendIds)->get();
        $friendDeclined = User::wherein('id', $declinedFriendIds)->get();

        $acceptRequestFriends = User::whereIn('id', $requestFriendAcceptIds)->get();
        $pendingRequestFriends = User::whereIn('id', $requestFriendPendingIds)->get();
        $declinedRequestFriends = User::whereIn('id', $requestFriendDeclinedIds)->get();


        if (isset($_GET["search"])){
            $search = $_GET["search"];
            $addFriends = User::where('name', 'LIKE', '%'.$search.'%')->whereNotIn('id', $allFriendIds)->get();
        }
        else {
            $addFriends = User::whereNotIn('id',$allFriendIds)->orderBy('totalVotes','desc')->take(5)->get();
        }



        $user = Auth::user();

        $topVotedThreads = Hkgliforum::orderBy('votes','desc')->take(1)->get();
        $topRepliesThreads = Hkgliforum::orderBy('replies','desc')->take(1)->get();
        $topViewsThreads = Hkgliforum::orderBy('views','desc')->take(1)->get();

        $topVotedMembers = User::orderBy('totalVotes', 'desc')->take(3)->get();

        return view('log.addfriend', compact('friendAccepted', 'friendPending', 'friendDeclined', 'acceptRequestFriends', 'pendingRequestFriends', 'declinedRequestFriends', 'addFriends', 'user', 'topVotedThreads','topRepliesThreads','topViewsThreads', 'topVotedMembers'));
    }


    public function fdforumindex(Request $request, $id){
        $categoryId = $request->category_id;
        $userId = $id;

        $user = User::find($userId);

        $userforums = Hkgliforum::where('user_Id', $userId)->get();

        
        if (!isset($_GET["search"])){
            if ($categoryId == 0){
                $hkgliforums = Hkgliforum::where('user_Id', $userId)->orderBy('created_at','desc')->get();
            }
            else {
                $hkgliforums = Hkgliforum::where('user_Id', $userId)->where('category_id', $categoryId)->orderBy('created_at','desc')->get();
            }
        }
        else {
            $search = $_GET["search"];
            $hkgliforums = Hkgliforum::where('user_Id', $userId)
            ->where('thread', 'LIKE', '%'.$search.'%')
            ->orderBy('created_at','desc')->with('category','user')->get();
        }

        $categories = Category::all();

        $forumuserlikes = Forumuserlike::where('user_Id', $userId)->get();


        $topVotedThreads = Hkgliforum::where('user_Id', $userId)->orderBy('votes','desc')->take(1)->get();
        $topRepliesThreads = Hkgliforum::where('user_Id', $userId)->orderBy('replies','desc')->take(1)->get();
        $topViewsThreads = Hkgliforum::where('user_Id', $userId)->orderBy('views','desc')->take(1)->get();

        $topVotedMembers = User::orderBy('totalVotes', 'desc')->take(3)->get();


        return view('log.frienddetails', compact('categoryId', 'user', 'userforums', 'hkgliforums', 'categories', 'forumuserlikes', 'topVotedThreads','topRepliesThreads','topViewsThreads', 'topVotedMembers'));

    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('log.newthread', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $hkgliforum = new Hkgliforum();
    
      if ($request->post !== null) {
          $hkgliforum->thread = $request->thread;
          $hkgliforum->category_Id = $request->category_id;
          $hkgliforum->post = $request->post;
          $hkgliforum->user_Id = Auth::id();
          $hkgliforum->save();

          return redirect()->route('allthread');
      } else {
          // Redirect back with the old input data
          return redirect()->back()
              ->withInput()
              ->withErrors(['post' => 'The content field cannot be empty.']);
      }
    }


    public function fdstore(Request $request)
    {
        $friend = new Friend();
    
      if ($request->friend_Id !== null) {
          $friend->user_Id = $request->friend_Id;
          $friend->friend_Id = $request->user_Id;
          $friend->status = "pending";
          $friend->save();

          return redirect()->route('log.addfriend');
      } else {
          // Redirect back with the old input data
          return redirect()->back()
              ->withInput()
              ->withErrors(['id' => 'The ID field cannot be empty.']);
      }
    }


    public function storeComment(Request $request)
    {
      if($request->comment !== null){
        $comment = new Comment();
        $comment->comment = $request->comment;
        $comment->hkgliforum_Id = $request->hkgliforum_Id;
        $comment->user_Id = Auth::id();
        $comment->save();

        return redirect()->route('userthread', ['id' => $comment->hkgliforum_Id]);
      }else{
        return redirect()->back();
      }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $hkgliforum = Hkgliforum::find($id);
        
        // increment on the view count
        $hkgliforum->views += 1;
        $hkgliforum->save();
        
        $comments = Comment::where('hkgliforum_Id', $id)->with('user')->get();

        return view('thread', compact('hkgliforum','comments'));
    }

    public function usershow($id)
    {
        $hkgliforum = Hkgliforum::find($id);

        // increment on the view count
        $hkgliforum->views += 1;
        $hkgliforum->save();
               
        $comments = Comment::where('hkgliforum_Id', $id)->with('user')->get();

        $forumuserlikes = Forumuserlike::where('user_Id', Auth::id())->get();
        $commentuserlikes = Commentuserlike::where('user_Id', Auth::id())->get();


        return view('log.userthread', compact('hkgliforum','comments','forumuserlikes','commentuserlikes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $hkgliforum = Hkgliforum::where('id',$id)->where('user_Id',Auth::id())->firstOrFail();
        $categories = Category::all();
        return view('log.editthread', compact('hkgliforum','categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $hkgliforum = Hkgliforum::find($id);
        
        if (Auth::id() == $hkgliforum->user_Id) {
            //update forum
            $hkgliforum->thread = $request->thread;
            $hkgliforum->category_Id = $request->category_id;
            $hkgliforum->post = $request->post;
            $hkgliforum->save();

            return redirect()->route('userthread', ['id' => $hkgliforum->id]);
        }
        else{
            return redirect('allthread')->withErrors('Unauthorized action.');
        }
    }

    public function fdacceptupdate(Request $request)
    {

        $friend = Friend::where('friend_Id', $request->friend_Id)->where('user_Id', $request->user_Id)->first();
        
        if (Auth::id() == $friend->user_Id) {
            //update forum
            $friend->status = "accepted";
            $friend->save();

            return redirect()->route('log.addfriend');
        }
        else{
            return redirect('log.addfriend')->withErrors('Unauthorized action.');
        }

    }

    public function fddeclineupdate(Request $request)
    {

        $friend = Friend::where('friend_Id', $request->friend_Id)->where('user_Id', $request->user_Id)->first();
        
        if (Auth::id() == $friend->user_Id) {
            //update forum
            $friend->status = "declined";
            $friend->save();

            return redirect()->route('log.addfriend');
        }
        else{
            return redirect('log.addfriend')->withErrors('Unauthorized action.');
        }

    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $hkgliforum = Hkgliforum::find($id);
        if (Auth::id() == $hkgliforum->user_Id) {
            $hkgliforum->delete();
            return redirect('dashboard');
        }
        else{
            return redirect('dashboard')->withErrors('Unauthorized action.');
        }
    }

    public function destroyAll($id)
    {
        $hkgliforum = Hkgliforum::find($id);
        if (Auth::id() == $hkgliforum->user_Id) {
            $hkgliforum->delete();
            return redirect('allthread');
        }
        else{
            return redirect('allthread')->withErrors('Unauthorized action.');
        }
    }

    public function likeThread($id)
    {
        $hkgliforum = Hkgliforum::find($id);
        $user = Auth::user();

        $existingLike = Forumuserlike::where('user_Id', $user->id)
        ->where('hkgliforum_Id', $id)
        ->first();

        if (!$existingLike) {
            $like = new Forumuserlike();
            $like->user_Id = $user->id;
            $like->hkgliforum_Id = $id;
            $like->likestatus = 1;
            $like->save();

            $hkgliforum->votes += 1;
            $hkgliforum->save();
        }
        elseif($existingLike->likestatus == 0 || $existingLike->likestatus == -1) {
            $existingLike->likestatus = 1;
            $existingLike->save();

            $hkgliforum->votes += 1;
            $hkgliforum->downs -= 1;

            $hkgliforum->save();
        }

        $this->updateUserVotes();

        return back();
    }

    public function dislikeThread($id)
    {
        $hkgliforum = Hkgliforum::find($id);
        $user = Auth::user();

        $existingLike = Forumuserlike::where('user_Id', $user->id)
        ->where('hkgliforum_Id', $id)
        ->first();

        if (!$existingLike) {
            $dislike = new Forumuserlike();
            $dislike->user_Id = $user->id;
            $dislike->hkgliforum_Id = $id;
            $dislike->likestatus = -1;
            $dislike->save();

            $hkgliforum->downs += 1;
            $hkgliforum->save();
        }
        elseif($existingLike->likestatus == 0 || $existingLike->likestatus == 1) {
            $existingLike->likestatus = -1;
            $existingLike->save();

            $hkgliforum->downs += 1;
            $hkgliforum->votes -= 1;

            $hkgliforum->save();
        }

        $this->updateUserVotes();

        return back();
    }

    
    public function likeComment($id)
    {
        $comment = Comment::find($id);
        $user = Auth::user();

        $existingLike = Commentuserlike::where('user_Id', $user->id)
        ->where('comment_Id', $id)
        ->first();

        if(!$existingLike) {
            $like = new Commentuserlike();
            $like->user_Id = $user->id;
            $like->comment_Id = $id;
            $like->likestatus = 1;
            $like->save();

            $comment->votes += 1;
            $comment->save();
        }
        elseif ($existingLike->likestatus == -1) {
            $existingLike->likestatus = 1;
            $existingLike->save();

            $comment->votes += 1;
            $comment->downs -= 1;

            $comment->save();

        }


        return back();
    }

    public function dislikeComment($id)
    {
        $comment = Comment::find($id);
        $user = Auth::user();

        $existingLike = Commentuserlike::where('user_Id', $user->id)
        ->where('comment_Id', $id)
        ->first();

        if(!$existingLike) {
            $dislike = new Commentuserlike();
            $dislike->user_Id = $user->id;
            $dislike->comment_Id = $id;
            $dislike->likestatus = -1;
            $dislike->save();

            $comment->downs += 1;
            $comment->save();
        }
        elseif ($existingLike->likestatus == 1) {
            $existingLike->likestatus = -1;
            $existingLike->save();

            $comment->downs += 1;
            $comment->votes -= 1;

            $comment->save();

        }

        return back();
    }



    private function updateUserVotes()
    {
        $userVotes = Hkgliforum::select('user_id', DB::raw('SUM(votes) as total_votes'))
            ->groupBy('user_id')
            ->get();

        foreach ($userVotes as $userVote) {
            User::where('id', $userVote->user_id)
                ->update(['totalVotes' => $userVote->total_votes]);
        }
    }

    private function updateNumberReplies()
    {
        // Get the number of replies for each thread
        $numberReplies = Comment::select('hkgliforum_Id', DB::raw('count(*) as replies'))
        ->groupBy('hkgliforum_Id')
        ->get();

        // Update the replies count in the Hkgliforum table
        foreach ($numberReplies as $numberReply) {
            Hkgliforum::where('id', $numberReply->hkgliforum_Id)
                ->update(['replies' => $numberReply->replies]);
        }
        
    }

    private function countLikeThread(){
        $numberLikes = Forumuserlike::select('hkgliforum_Id', DB::raw('SUM(likestatus) as totalLikes'))
        ->where('likestatus',1)
        ->groupBy('hkgliforum_Id')
        ->get();

        foreach ($numberLikes as $numberLike) {
            Hkgliforum::where('id', $numberLike->hkgliforum_Id)
            ->update(['votes'=>$numberLike->totalLikes]);
        }
    }

    private function countDislikeThread(){
        $numberDislikes = Forumuserlike::select('hkgliforum_Id', DB::raw('SUM(-likestatus) as totalDislikes'))
        ->where('likestatus',-1)
        ->groupBy('hkgliforum_Id')
        ->get();

        foreach ($numberDislikes as $numberDislike) {
            Hkgliforum::where('id', $numberDislike->hkgliforum_Id)
            ->update(['downs'=>$numberDislike->totalDislikes]);
        }
    }

    private function countLikeComment(){
        $numberLikes = Commentuserlike::select('comment_Id', DB::raw('SUM(likestatus) as totalLikes'))
        ->where('likestatus',1)
        ->groupBy('comment_Id')
        ->get();

        foreach ($numberLikes as $numberLike) {
            Comment::where('id', $numberLike->comment_Id)
            ->update(['votes'=>$numberLike->totalLikes]);
        }
    }

    private function countDislikeComment(){
        $numberDislikes = Commentuserlike::select('comment_Id', DB::raw('SUM(-likestatus) as totalDislikes'))
        ->where('likestatus',-1)
        ->groupBy('comment_Id')
        ->get();

        foreach ($numberDislikes as $numberDislike) {
            Comment::where('id', $numberDislike->comment_Id)
            ->update(['downs'=>$numberDislike->totalDislikes]);
        }
    }

}
