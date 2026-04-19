<?php

namespace App\Http\Controllers\API;
use App\Models\Post;
use App\Http\Controllers\Controller;
use App\Http\Controllers\API\BaseController as BaseController;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class PostController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['posts'] = Post::all();

    return $this->sendResponse($data, 'Post created successfully');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $validateUser = Validator::make(
            
            $request->all(),
            
            [
                'title' =>"required",
                'description' => "required",
                'image' => "required|mimes:png,jpg,gif",
            ]
        );

        if($validateUser->fails()){
            return response()->json([
                'status' => false,
                'message' => 'valdation error',
                'error' => $validateUser->errors()->all()
             ],401);
        }

        $img = $request->image;
        $ext = $img->getclientOriginalExtension();
         $imageName = time().'.'.$ext;
         $img->move(public_path(). '/uploads',$imageName);
        $post = Post::create([
            'title'=> $request->title,
            'description'=> $request->description,
            'image'=> $imageName,
            'user_id' => $request->user()->id,
        ]);

        return $this->sendResponse($post,'Post created successfully');

    }

     public function list(Request $request)
    {
    $posts = Post::where('user_id', $request->user()->id)->paginate(5);

    return response()->json([
        'status' => true,
        'data' => $posts,
        'message'=> 'all post list'
    ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data['post'] = Post::select(
            'id',
            'title',
            'description',
            'image'
        )->where(['id'=> $id])->get();

        return $this->sendResponse($data,'Single Post created successfully');
        
    }

    /**
     * Update the specified resource in storage.
     */

public function update(Request $request, string $id)
{
    $validateUser = Validator::make($request->all(), [
        'title' => "required",
        'description' => "required",
        'image' => "required|mimes:png,jpg,gif",
    ]);

    if ($validateUser->fails()) {

        return $this->sendError('Validation Error',$validateUser->errors()->all());
    }

    $postImage = Post::select('id','image')->where('id', $id)->first();

    if (!$postImage) {
        return response()->json([
            'status' => false,
            'message' => 'Post not found'
        ], 404);

    }

    if ($request->hasFile('image')) {

        $path = public_path('/uploads/');

        if ($postImage->image && file_exists($path.$postImage->image)) {
            unlink($path.$postImage->image);
        }

        $img = $request->file('image');
        $ext = $img->getClientOriginalExtension();
        $imageName = time().'.'.$ext;

        $img->move($path, $imageName);

    } else {
        $imageName = $postImage->image;
    }

    $post = Post::where('id', $id)->update([
        'title'=> $request->title,
        'description'=> $request->description,
        'image'=> $imageName,
    ]);

return $this->sendResponse($post,'Post Updated Successfully');

}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $imagePath = Post::select('image')->where('id',$id)->get();
        $filePath = public_path(). '/uploads/'. $imagePath[0] ['image'];

        unlink($filePath);
        $postImage = Post::where('id',$id)->delete();

        return $this->sendResponse($postImage,'Your Post has been removed');
    }



}
