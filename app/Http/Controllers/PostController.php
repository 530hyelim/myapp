<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{
    public function getAllPost() {
        $posts = DB::table('posts')->get();
        return view('posts', compact('posts'));
    }

    public function addPost() {
        return view('add-post'); // add-post.blade.php
    }

    public function addPostSubmit(Request $request) {
        DB::table('posts')->insert([
            'subject' => $request->subject,
            'content' => $request->content,
        ]);
        return back()->with('post_created', '글이 성공적으로 등록되었습니다.'); // 세션 생성
    }

    // 개별 글 보기
    public function getPostById($id) {
        $post = DB::table('posts')->where('id', $id)->first();
        return view('single-post', compact('post')); // ['post' => array()];
    }

    // 수정 form
    public function editPost($id) {
        $post = DB::table('posts')->where('id', $id)->first();
        return view('edit-post', compact('post'));
    }

    // 수정 처리
    public function updatePost(Request $request) {
        DB::table('posts')->where('id', $request->id)->update([
            'subject' => $request->subject,
            'content' => $request->content,
        ]);
        return back()->with('post_updated', '글이 성공적으로 수정되었습니다.');
    }

    // 삭제 처리
    public function deletePost($id) {
        DB::table('posts')->where('id', $id)->delete();
        return back()->with('post_deleted', '글이 성공적으로 삭제되었습니다.');
    }

    public function innerJoinClause() {
        $posts = DB::table('users')
        ->select('posts.id', 'users.name', 'posts.subject', 'posts.content', 'users.email')
        ->join('posts', 'users.id', '=', 'posts.user_id')
        ->get();
        return view('join-view', compact('posts'));
    }

    public function getAllPostsUsingModel() {
        $posts = Post::all();
        return view('all-view', compact('posts'));
    }
}
