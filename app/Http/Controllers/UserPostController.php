<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Helper\ApiResponse;
use Illuminate\Auth\Access\AuthorizationException;
class UserPostController extends Controller
{
    //
    use ApiResponse;
    // Add Post
    public function addPost(Request $request)
    {
        try {
        $this->authorize('create', Post::class);
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->apiError('Validation Error', $validator->errors(), 422);
        }
        $post = $validator->validated();
        $user = Auth::user();

        $user->posts()->create($post);

        return $this->apiSuccess('Post created successfully', $post, 201);
    } catch (AuthorizationException $e) {

        return $this->apiError('Unauthorized', null, 403);

    }
}
    // Add Comment to Post
    public function addComment(Request $request, Post $post)
    {
        try {
        $this->authorize('view', $post);
        $validator = Validator::make($request->all(), [
            'comment_text' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->apiError('Validation Error', $validator->errors(), 422);
        }
        $comment= $validator->validated();
        $post = $post->comments();
        if (!$post) {
            return $this->apiError('Post not found', null, 404);
        }
        $post->create($comment);

        return $this->apiSuccess('Comment added successfully', $comment, 201);
    } catch (AuthorizationException $e) {
        return $this->apiError('Unauthorized', null, 403);
    }
    }
  // Get User Posts
    public function getUserPosts(User $user)
    {
       try {
        $this->authorize('view', $user);
        if (!$user) {
            return $this->apiError('User not found', null, 404);
        }
       $posts = $user->load('posts');
        return $this->apiSuccess('User posts retrieved successfully', $posts, 200);
    } catch (AuthorizationException $e) {
        return $this->apiError('Unauthorized', null, 403);
    }
    }
    // Get User Comments
    public function getUserComments(User $user)
    {
        try {
        $this->authorize('view', $user);
        if (!$user) {
            return $this->apiError('User not found', null, 404);
        }

        $comments = $user->load('comments');

        return $this->apiSuccess('User comments retrieved successfully', $comments, 200);
    } catch (AuthorizationException $e) {
        return $this->apiError('Unauthorized', null, 403);
    }
    }
   // Get Post Comments
    public function getPostComments(Post $post)
    {
        try{
        $this->authorize('view', $post);
        if (!$post) {
            return $this->apiError('Post not found', null, 404);
        }

        $comments = $post->comments;

        return $this->apiSuccess('Post comments retrieved successfully', $comments, 200);
    } catch (AuthorizationException $e) {
        return $this->apiError('Unauthorized', null, 403);
    }
    }
    // Delete Post
    public function deletePost(Post $post)
    {
       try {
        $this->authorize('delete', $post);
        if (!$post) {
            return $this->apiError('Post not found', null, 404);
        }

        $post->delete();

        return $this->apiSuccess('Post deleted successfully', null, 200);
    } catch (AuthorizationException $e) {
        return $this->apiError('Unauthorized', null, 403);
    }
    }
   // Delete Comment
    public function deleteComment(Comment $comment)
    {
        try {
        $this->authorize('delete', $comment);
        if (!$comment) {
            return $this->apiError('Comment not found', null, 404);
        }
        $comment->delete();
        return $this->apiSuccess('Comment deleted successfully', null, 200);
    } catch (AuthorizationException $e) {
        return $this->apiError('Unauthorized', null, 403);
    }
    }

    // Update Post
    public function updatePost(Request $request, Post $post)
    {
        try {
        $this->authorize('update', $post);
        if (!$post) {
            return $this->apiError('Post not found', null, 404);
        }
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required|string',
        ]);

        if ($validator->fails()) {
            return $this->apiError('Validation Error', $validator->errors(), 422);
        }

        $postData = $validator->validated();
        $post->update($postData);

        return $this->apiSuccess('Post updated successfully', $post, 200);
    } catch (AuthorizationException $e) {
        return $this->apiError('Unauthorized', null, 403);  
    }
    }

    // Update Comment
    public function updateComment(Request $request, Comment $comment)
    {
        try{
            $this->authorize('update', Post::class);
        if (!$comment) {
            return $this->apiError('Comment not found', null, 404);
        }
        $validator = Validator::make($request->all(), [
            'comment_text' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->apiError('Validation Error', $validator->errors(), 422);
        }

        $commentData = $validator->validated();
        $comment->update($commentData);
        return $this->apiSuccess('Comment updated successfully', $comment, 200);
    } catch (AuthorizationException $e) {
        return $this->apiError('Unauthorized', null, 403);
    }
    }
}
