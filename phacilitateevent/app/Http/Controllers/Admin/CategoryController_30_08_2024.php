<?php



namespace App\Http\Controllers\Admin;



use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\Role;
use App\Models\FacilitedItem;
class CategoryController extends Controller

{

    public function index()

    {

        $category = DB::table('category')->get();

        $pageHeader = "Category MANAGEMENT";

        return view('admin.category.add', compact('category', 'pageHeader'));

    }



    public function add(Request $request)

    {

        $data = new Category();   

        $data->title = $request->title;

        $data->parent = $request->parent;

        $data->status = $request->status;

        dd($data);

        $data->save();

        session()->flash('message', 'Category successfully Created.');

        return redirect('/connect/category/list');

    }



    public function list()

    {

        $data = DB::table('category')->get();

        //dd($data);

        $pageHeader = "Category MANAGEMENT";

        return view('admin.category.list', compact('data', 'pageHeader'));

    }
    public function create()
    {
        $categories = Category::where('status', 1)->get();
        $roles = Role::all();
        return view('admin.facilited_items.create', compact('categories', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'facilited_items.*' => 'required',
            'category_id.*' => 'required',
            'role_id.*' => 'required',
        ]);
       
        foreach ($request->facilited_items as $index => $item) {
            FacilitedItem::create([
                'facilited_items' => $item,
                'category_id' => $request->category_id[$index],
                'role_id' => $request->role_id[$index],
            ]);
        }

        return redirect()->back()->with('success', 'Facilited items added successfully.');
    }
    public function view()
    {
        $facilitedItems = FacilitedItem::with('category', 'role')->get();
        return view('admin.facilited_items.index', compact('facilitedItems'));
    }

    public function edit($facilited_id)
    {
        $facilitedItem = FacilitedItem::findOrFail($facilited_id);
        $categories = Category::where('status', 1)->get();
        $roles = Role::all();
        return view('admin.facilited_items.edit', compact('facilitedItem', 'categories', 'roles'));
    }
    
    public function update(Request $request, $facilited_id)
    {
        $request->validate([
            'facilited_items' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'role_id' => 'required|exists:roles,id',
        ]);
    
        $facilitedItem = FacilitedItem::findOrFail($facilited_id);
        $facilitedItem->update([
            'facilited_items' => $request->facilited_items,
            'category_id' => $request->category_id,
            'role_id' => $request->role_id,
        ]);
    
        return redirect()->route('facilited_items.index')->with('success', 'Facilited item updated successfully.');
    }
    public function delete($facilited_id)
{
    $facilitedItem = FacilitedItem::findOrFail($facilited_id);
    $facilitedItem->delete();
    return redirect()->route('facilited_items.index')->with('success', 'state deleted successfully.');
}    
}

