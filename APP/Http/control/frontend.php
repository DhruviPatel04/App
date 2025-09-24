<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Product;
use App\Models\Category;
use App\Models\PostTag;
use App\Models\PostCategory;
use App\Models\Post;
use App\Models\Cart;
use App\Models\Brand;
use App\User;
use Auth;
use Session;
use Newsletter;
use DB;
use Hash;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function redirectUser(Request $request)
    {
        return redirect()->route($request->user()->role);
    }

    public function homePage()
    {
        $featuredProducts = Product::where('status', 'active')
            ->where('is_featured', 1)
            ->orderBy('price', 'DESC')
            ->limit(2)
            ->get();

        $recentPosts = Post::where('status', 'active')
            ->orderBy('id', 'DESC')
            ->limit(3)
            ->get();

        $activeBanners = Banner::where('status', 'active')
            ->limit(3)
            ->orderBy('id', 'DESC')
            ->get();

        $latestProducts = Product::where('status', 'active')
            ->orderBy('id', 'DESC')
            ->limit(8)
            ->get();

        $categories = Category::where('status', 'active')
            ->where('is_parent', 1)
            ->orderBy('title', 'ASC')
            ->get();

        return view('frontend.index')
            ->with('featured', $featuredProducts)
            ->with('posts', $recentPosts)
            ->with('banners', $activeBanners)
            ->with('product_lists', $latestProducts)
            ->with('category_lists', $categories);
    }

    public function aboutPage()
    {
        return view('frontend.pages.about-us');
    }

    public function contactPage()
    {
        return view('frontend.pages.contact');
    }

    public function showProductDetail($slug)
    {
        $product = Product::getProductBySlug($slug);
        if ($product) {
            $product->increment('view_count');
        }
        return view('frontend.pages.product_detail')->with('product_detail', $product);
    }

    public function productGridView()
    {
        $query = Product::query();
        $recentProducts = Product::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();

        if (!empty($_GET['category'])) {
            $categorySlugs = explode(',', $_GET['category']);
            $categoryIds = Category::whereIn('slug', $categorySlugs)->pluck('id')->toArray();
            $query->whereIn('cat_id', $categoryIds);
        }

        if (!empty($_GET['brand'])) {
            $brandSlugs = explode(',', $_GET['brand']);
            $brandIds = Brand::whereIn('slug', $brandSlugs)->pluck('id')->toArray();
            $query->whereIn('brand_id', $brandIds);
        }

        if (!empty($_GET['sortBy'])) {
            $sortField = $_GET['sortBy'] === 'title' ? 'title' : 'price';
            $sortOrder = $_GET['sortBy'] === 'title' ? 'ASC' : 'ASC';
            $query->orderBy($sortField, $sortOrder);
        }

        if (!empty($_GET['price'])) {
            $priceRange = explode('-', $_GET['price']);
            $query->whereBetween('price', $priceRange);
        }

        $perPage = !empty($_GET['show']) ? intval($_GET['show']) : 9;
        $products = $query->where('status', 'active')->paginate($perPage);

        return view('frontend.pages.product-grids')
            ->with('products', $products)
            ->with('recent_products', $recentProducts)
            ->with('product_lists', $products)
            ->with('issearch', false);
    }

    public function productListView()
    {
        $query = Product::query();
        $recentProducts = Product::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();

        if (!empty($_GET['category'])) {
            $categorySlugs = explode(',', $_GET['category']);
            $categoryIds = Category::whereIn('slug', $categorySlugs)->pluck('id')->toArray();
            $query->whereIn('cat_id', $categoryIds);
        }

        if (!empty($_GET['brand'])) {
            $brandSlugs = explode(',', $_GET['brand']);
            $brandIds = Brand::whereIn('slug', $brandSlugs)->pluck('id')->toArray();
            $query->whereIn('brand_id', $brandIds);
        }

        if (!empty($_GET['sortBy'])) {
            $sortField = $_GET['sortBy'] === 'title' ? 'title' : 'price';
            $query->orderBy($sortField, 'ASC');
        }

        if (!empty($_GET['price'])) {
            $priceRange = explode('-', $_GET['price']);
            $query->whereBetween('price', $priceRange);
        }

        $perPage = !empty($_GET['show']) ? intval($_GET['show']) : 6;
        $products = $query->where('status', 'active')->paginate($perPage);

        return view('frontend.pages.product-lists')
            ->with('products', $products)
            ->with('recent_products', $recentProducts)
            ->with('product_lists', $products);
    }

    public function searchProducts(Request $request)
    {
        $query = Product::query();
        $recentProducts = Product::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();

        $searchTerm = $request->input('search');
        $query->where(function ($q) use ($searchTerm) {
            $q->orWhere('title', 'like', "%$searchTerm%")
              ->orWhere('slug', 'like', "%$searchTerm%")
              ->orWhere('summary', 'like', "%$searchTerm%")
              ->orWhere('description', 'like', "%$searchTerm%")
              ->orWhere('price', 'like', "%$searchTerm%");
        });

        $products = $query->orderBy('id', 'DESC')->paginate(9);

        return view('frontend.pages.product-grids')
            ->with('products', $products)
            ->with('recent_products', $recentProducts)
            ->with('product_lists', $products);
    }

    public function productsByBrand(Request $request)
    {
        $brandProducts = Brand::getProductByBrand($request->slug);
        $recentProducts = Product::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();
        $view = request()->is('e-shop.loc/product-grids') ? 'product-grids' : 'product-lists';

        return view("frontend.pages.$view")
            ->with('products', $brandProducts->products)
            ->with('recent_products', $recentProducts)
            ->with('product_lists', $brandProducts->products);
    }

    public function productsByCategory(Request $request)
    {
        $categoryProducts = Category::getProductByCat($request->slug);
        $recentProducts = Product::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();
        $view = request()->is('e-shop.loc/product-grids') ? 'product-grids' : 'product-lists';

        return view("frontend.pages.$view")
            ->with('products', $categoryProducts->products)
            ->with('recent_products', $recentProducts)
            ->with('product_lists', $categoryProducts->products);
    }

    public function productsBySubCategory(Request $request)
    {
        $subCategoryProducts = Category::getProductBySubCat($request->sub_slug);
        $recentProducts = Product::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();
        $view = request()->is('e-shop.loc/product-grids') ? 'product-grids' : 'product-lists';

        return view("frontend.pages.$view")
            ->with('products', $subCategoryProducts->sub_products)
            ->with('recent_products', $recentProducts)
            ->with('product_lists', $subCategoryProducts->sub_products);
    }

    public function blogList()
    {
        $query = Post::query();
        $recentPosts = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();

        if (!empty($_GET['category'])) {
            $catIds = PostCategory::whereIn('slug', explode(',', $_GET['category']))->pluck('id')->toArray();
            $query->whereIn('post_cat_id', $catIds);
        }

        if (!empty($_GET['tag'])) {
            $tagIds = PostTag::whereIn('slug', explode(',', $_GET['tag']))->pluck('id')->toArray();
            $query->whereIn('post_tag_id', $tagIds);
        }

        $perPage = !empty($_GET['show']) ? intval($_GET['show']) : 9;
        $posts = $query->where('status', 'active')->orderBy('id', 'DESC')->paginate($perPage);

        return view('frontend.pages.blog')
            ->with('posts', $posts)
            ->with('recent_posts', $recentPosts);
    }

    public function blogDetailPage($slug)
    {
        $post = Post::getPostBySlug($slug);
        $recentPosts = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();
        return view('frontend.pages.blog-detail')
            ->with('post', $post)
            ->with('recent_posts', $recentPosts);
    }

    public function searchBlog(Request $request)
    {
        $searchTerm = $request->input('search');
        $query = Post::query();
        $recentPosts = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();

        $query->where(function ($q) use ($searchTerm) {
            $q->orWhere('title', 'like', "%$searchTerm%")
              ->orWhere('quote', 'like', "%$searchTerm%")
              ->orWhere('summary', 'like', "%$searchTerm%")
              ->orWhere('description', 'like', "%$searchTerm%")
              ->orWhere('slug', 'like', "%$searchTerm%");
        });

        $posts = $query->orderBy('id', 'DESC')->paginate(8);

        return view('frontend.pages.blog')
            ->with('posts', $posts)
            ->with('recent_posts', $recentPosts);
    }

    public function blogByCategory(Request $request)
    {
        $categoryPosts = PostCategory::getBlogByCategory($request->slug);
        $recentPosts = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();
        return view('frontend.pages.blog')
            ->with('posts', $categoryPosts->post)
            ->with('recent_posts', $recentPosts);
    }

    public function blogByTag(Request $request)
    {
        $tagPosts = Post::getBlogByTag($request->slug);
        $recentPosts = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();
        return view('frontend.pages.blog')
            ->with('posts', $tagPosts)
            ->with('recent_posts', $recentPosts);
    }

    public function loginForm()
    {
        return view('frontend.pages.login');
    }

    public function loginSubmit(Request $request)
    {
        $credentials = $request->only(['email', 'password']);

        if (Auth::attempt(array_merge($credentials, ['status' => 'active']))) {
            Session::put('user', $credentials['email']);
            request()->session()->flash('success', 'Logged in successfully!');
            return redirect()->route('home');
        }

        request()->session()->flash('error', 'Invalid email or password, please try again!');
        return redirect()->back();
    }

    public function logoutUser()
    {
        if (Auth::check() && Auth::user()->role === 'user') {
            Session::forget('user');
            Auth::logout();
            request()->session()->flash('success', 'Logged out successfully');
            return redirect()->route('login.form');
        }
        return back();
    }

    public function registerForm()
    {
        return view('frontend.pages.register');
    }

    public function registerSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:2',
            'email' => 'required|string|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $userData = $request->all();
        $user = $this->createUser($userData);
        Session::put('user', $userData['email']);

        if ($user) {
            request()->session()->flash('success', 'Registered successfully');
            return redirect()->route('home');
        }

        request()->session()->flash('error', 'Please try again!');
        return back();
    }

    protected function createUser(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'user',
            'status' => 'active',
        ]);
    }

    public function showPasswordResetForm()
    {
        return view('auth.passwords.old-reset');
    }

    public function subscribeNewsletter(Request $request)
    {
        if (!Newsletter::isSubscribed($request->email)) {
            Newsletter::subscribePending($request->email);

            if (Newsletter::lastActionSucceeded()) {
                request()->session()->flash('success', 'Subscribed! Please check your email');
                return redirect()->route('home');
            }

            return back()->with('error', 'Something went wrong! Please try again');
        }

        request()->session()->flash('error', 'Already Subscribed');
        return back();
    }
}
