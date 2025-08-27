<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Blog;
use App\Models\User;
use App\Models\Category;
use App\Models\ProjectContent;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index (){
        
        $totalBlog = Blog::count();
        $publishedCount = Blog::where('status', 'published')->count();
        $draftCount = Blog::where('status', 'draft')->count();

        $latestBlogs = Blog::with('category')
            ->where('status', 'published')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('admin.dashboard', compact('totalBlog', 'publishedCount', 
        'draftCount', 'latestBlogs'));
    }

    public function userlist()
    {
        $users = User::paginate(10);
        return view('admin.user', compact('users'));
    }
    

    public function user_edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users-edit', compact('user'));
    }

    public function user_update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:users,email,' . $user->id,
            'mobile' => 'required|string|max:15|unique:users,mobile,' . $user->id,
            'status' => 'required|in:0,1',
            'password' => 'nullable|min:6',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->mobile = $validated['mobile'];
        $user->status = $validated['status'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('user.list')->with('success_msg', 'User updated successfully.');
    }

    public function userupdateStatus(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->status = $request->status;
        $user->save();

        return response()->json(['success_msg' => 'Status updated successfully.']);
    }    

    public function blog(){

        $blogs = Blog::with('category')
                 ->latest()
                 ->paginate(10);
        return view('admin.blog.blog', compact('blogs'));

    }

    public function create()
    {
        $categories = Category::with('children')
        ->whereNull('parent_id') // only top-level categories
        ->where('status', 'active')
        ->get();
        return view('admin.blog.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'       => 'required|exists:categories,id',
            'title'             => 'required|string|max:255',
            'slug'              => 'required',
            'short_description' => 'nullable|string',
            'content'           => 'required|string',
            'price'           => 'required',
            'thumbnail'         => 'nullable|image|mimes:jpg,jpeg,png',
            'status'            => 'required|in:published,draft',
            'meta_title'        => 'nullable|string|max:255',
            'meta_desc'         => 'nullable|string',
            'meta_keywords'     => 'nullable|string',
        ]);

        $data = $request->only([
            'category_id', 'title', 'slug', 'short_description', 'content',
            'status', 'meta_title', 'meta_desc', 'meta_keywords', 'offer_date', 'price'
        ]);

        // Generate slug if empty
        $data['slug'] = Str::lower($data['slug']);

        // Handle thumbnail
        if ($request->hasFile('thumbnail')) {        

            $imagePath = uploadWebp($request->thumbnail, 'blogs');
            $data['thumbnail'] = $imagePath['webp'] ?? '';
        }

        $blog = Blog::create($data);

        if ($data['status'] === 'published') {
            Blog::where('id', '!=', $blog->id)->update(['status' => 'draft']);
        }

        return redirect()->route('ad.product.index')->with('success_msg', 'Product created successfully.');
    }

    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        $categories = Category::with('children')
        ->whereNull('parent_id') // only top-level categories
        ->where('status', 'active')
        ->get();
        return view('admin.blog.edit', compact('blog', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);

        $request->validate([
            'category_id'       => 'required|exists:categories,id',
            'title'             => 'required|string|max:255',
            'slug'              => 'required',
            'short_description' => 'required|string',
            'content'           => 'required|string',
            'price'           => 'required',
            'thumbnail'         => 'nullable|image|mimes:jpg,jpeg,png',
            'status'            => 'required|in:published,draft',
            'meta_title'        => 'required|string|max:255',
            'meta_desc'         => 'required|string',
            'meta_keywords'     => 'required|string',
        ]);

        $data = $request->only([
            'category_id', 'title', 'slug', 'short_description', 'content',
            'status', 'meta_title', 'meta_desc', 'meta_keywords', 'offer_date', 'price'
        ]);

        if ($data['status'] === 'published') {
            Blog::where('id', '!=', $blog->id)->update(['status' => 'draft']);
        }

        // Generate slug if empty
        $data['slug'] = Str::lower($data['slug']);

        // Handle new thumbnail
        if ($request->hasFile('thumbnail')) {

            if ($blog->thumbnail && file_exists(public_path($blog->thumbnail))) {
                unlink(public_path($blog->thumbnail));
            }

            $imagePath = uploadWebp($request->thumbnail, 'blogs');
            $data['thumbnail'] = $imagePath['webp'] ?? $imagePath['original'];
        }

        $blog->update($data);

        return redirect()->route('ad.product.index')->with('success_msg', 'Product updated successfully.');
    }


    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);

        // Delete thumbnail file if exists
        if ($blog->thumbnail && file_exists(public_path($blog->thumbnail))) {
            unlink(public_path($blog->thumbnail));
        }

        $blog->delete();

        return redirect()->back()->with('success_msg', 'Product deleted successfully.');
    }


    public function adminIndex()
    {
        $blog = ProjectContent::find('1'); // or paginate if needed

        return view('admin.heding.edit', compact('blog'));
    }

    public function updateHeadingAndContent(Request $request, ProjectContent $projectContent)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $projectContent->update([
            'title'   => $request->title,
            'content' => $request->content,
        ]);

        return redirect()->back()->with('success_msg', 'Blog title and content updated successfully.');

    }

}
