const fs=require('fs'), path=require('path');
const put=(p,s)=>{fs.mkdirSync(path.dirname(p),{recursive:true});fs.writeFileSync(p,s)};
put('bootstrap/app.php',`<?php
use Illuminate\\Foundation\\Application;
use Illuminate\\Foundation\\Configuration\\Exceptions;
use Illuminate\\Foundation\\Configuration\\Middleware;
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', api: __DIR__.'/../routes/api.php', commands: __DIR__.'/../routes/console.php', health: '/up')
    ->withMiddleware(function (Middleware $middleware): void {})
    ->withExceptions(function (Exceptions $exceptions): void {})->create();
`);
put('routes/api.php',`<?php
use Illuminate\\Support\\Facades\\Route;
use App\\Http\\Controllers\\CategoryController;
use App\\Http\\Controllers\\ProductController;
use App\\Http\\Controllers\\UserController;
use App\\Http\\Controllers\\CartItemController;
Route::get('/test', fn () => response()->json(['message' => 'API is working!']));
Route::apiResource('categories', CategoryController::class);
Route::apiResource('products', ProductController::class);
Route::apiResource('users', UserController::class);
Route::apiResource('cart', CartItemController::class)->parameters(['cart' => 'cartItem']);
`);
const migrations={
'2026_01_01_000001_create_categories_table.php':`Schema::create('categories', function (Blueprint $table) { $table->id(); $table->string('name')->unique(); $table->text('description')->nullable(); $table->timestamps(); });`,
'2026_01_01_000002_create_products_table.php':`Schema::create('products', function (Blueprint $table) { $table->id(); $table->foreignId('category_id')->constrained()->restrictOnDelete(); $table->string('name'); $table->text('description')->nullable(); $table->decimal('price', 10, 2); $table->unsignedInteger('stock'); $table->string('image')->nullable(); $table->timestamps(); });`,
'2026_01_01_000003_create_cart_items_table.php':`Schema::create('cart_items', function (Blueprint $table) { $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->foreignId('product_id')->constrained()->cascadeOnDelete(); $table->unsignedInteger('quantity'); $table->unique(['user_id','product_id']); $table->timestamps(); });`
};
for(const [p,create] of Object.entries(migrations)){const table=p.match(/create_(.*)_table/)[1];put('database/migrations/'+p,`<?php
use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;
return new class extends Migration {
 public function up(): void { ${create} }
 public function down(): void { Schema::dropIfExists('${table}'); }
};
`)}
const models={
Category:`protected $fillable = ['name','description'];
 public function products(): HasMany { return $this->hasMany(Product::class); }`,
Product:`protected $fillable = ['category_id','name','description','price','stock','image'];
 protected function casts(): array { return ['price'=>'decimal:2','stock'=>'integer']; }
 public function category(): BelongsTo { return $this->belongsTo(Category::class); }
 public function cartItems(): HasMany { return $this->hasMany(CartItem::class); }`,
CartItem:`protected $fillable = ['user_id','product_id','quantity'];
 protected function casts(): array { return ['quantity'=>'integer']; }
 public function user(): BelongsTo { return $this->belongsTo(User::class); }
 public function product(): BelongsTo { return $this->belongsTo(Product::class); }`
};
for(const [n,body] of Object.entries(models))put('app/Models/'+n+'.php',`<?php
namespace App\\Models;
use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;
use Illuminate\\Database\\Eloquent\\Relations\\HasMany;
class ${n} extends Model { ${body} }
`);
let user=fs.readFileSync('app/Models/User.php','utf8');user=user.replace('use Illuminate\\Notifications\\Notifiable;', 'use Illuminate\\Notifications\\Notifiable;\nuse Illuminate\\Database\\Eloquent\\Relations\\HasMany;');user=user.replace('    use HasFactory, Notifiable;', '    use HasFactory, Notifiable;\n\n    public function cartItems(): HasMany { return $this->hasMany(CartItem::class); }');put('app/Models/User.php',user);
const fields={Category:`'id'=>$this->id,'name'=>$this->name,'description'=>$this->description,'created_at'=>$this->created_at`,Product:`'id'=>$this->id,'category_id'=>$this->category_id,'name'=>$this->name,'description'=>$this->description,'price'=>$this->price,'stock'=>$this->stock,'image'=>$this->image,'category'=>new CategoryResource($this->whenLoaded('category')),'created_at'=>$this->created_at`,User:`'id'=>$this->id,'name'=>$this->name,'email'=>$this->email,'created_at'=>$this->created_at`,CartItem:`'id'=>$this->id,'user_id'=>$this->user_id,'product_id'=>$this->product_id,'quantity'=>$this->quantity,'product'=>new ProductResource($this->whenLoaded('product')),'created_at'=>$this->created_at`};
for(const [n,f] of Object.entries(fields))put('app/Http/Resources/'+n+'Resource.php',`<?php
namespace App\\Http\\Resources;
use Illuminate\\Http\\Request;
use Illuminate\\Http\\Resources\\Json\\JsonResource;
class ${n}Resource extends JsonResource { public function toArray(Request $request): array { return [${f}]; } }
`);
const opts={
Category:{model:'Category',var:'category',route:'category',rules:`'name'=>'required|string|max:255|unique:categories,name','description'=>'nullable|string'`,update:`'name'=>'sometimes|required|string|max:255|unique:categories,name,'. $category->id,'description'=>'nullable|string'`,load:''},
Product:{model:'Product',var:'product',route:'product',rules:`'category_id'=>'required|exists:categories,id','name'=>'required|string|max:255','description'=>'nullable|string','price'=>'required|numeric|min:0','stock'=>'required|integer|min:0','image'=>'nullable|string|max:255'`,update:`'category_id'=>'sometimes|required|exists:categories,id','name'=>'sometimes|required|string|max:255','description'=>'nullable|string','price'=>'sometimes|required|numeric|min:0','stock'=>'sometimes|required|integer|min:0','image'=>'nullable|string|max:255'`,load:'category'},
User:{model:'User',var:'user',route:'user',rules:`'name'=>'required|string|max:255','email'=>'required|email|max:255|unique:users,email','password'=>'required|string|min:8'`,update:`'name'=>'sometimes|required|string|max:255','email'=>'sometimes|required|email|max:255|unique:users,email,'. $user->id,'password'=>'sometimes|required|string|min:8'`,load:''},
CartItem:{model:'CartItem',var:'cartItem',route:'cartItem',rules:`'user_id'=>'required|exists:users,id','product_id'=>'required|exists:products,id','quantity'=>'required|integer|min:1'`,update:`'user_id'=>'sometimes|required|exists:users,id','product_id'=>'sometimes|required|exists:products,id','quantity'=>'sometimes|required|integer|min:1'`,load:'product'}
};
for(const [n,o] of Object.entries(opts)){
const r='$'+o.var, m=o.model, load=o.load?`->load('${o.load}')`:'';
let extra=n==='User'?` if (array_key_exists('password', $data)) $data['password'] = Hash::make($data['password']);`:'';
let unique=n==='CartItem'?`if (CartItem::where('user_id', $data['user_id'])->where('product_id', $data['product_id'])->exists()) return response()->json(['message'=>'Product already in this cart. Update its quantity instead.'], 422);`:'';
let updateUnique=n==='CartItem'?`if (CartItem::where('user_id', $data['user_id'] ?? ${r}->user_id)->where('product_id', $data['product_id'] ?? ${r}->product_id)->whereKeyNot(${r}->id)->exists()) return response()->json(['message'=>'Product already in this cart.'], 422);`:'';
put('app/Http/Controllers/'+n+'Controller.php',`<?php
namespace App\\Http\\Controllers;
use App\\Models\\${m};
use App\\Http\\Resources\\${n}Resource;
use Illuminate\\Http\\Request;
${n==='User'?'use Illuminate\\Support\\Facades\\Hash;':''}
class ${n}Controller extends Controller {
 public function index() { return ${n}Resource::collection(${m}::query()${o.load?`->with('${o.load}')`:''}->get()); }
 public function store(Request $request) { $data=$request->validate([${o.rules}]); ${extra} ${unique} ${r}=${m}::create($data); return (new ${n}Resource(${r}${load}))->response()->setStatusCode(201); }
 public function show(${m} ${r}) { return new ${n}Resource(${r}${load}); }
 public function update(Request $request, ${m} ${r}) { $data=$request->validate([${o.update}]); ${extra} ${updateUnique} ${r}->update($data); return new ${n}Resource(${r}->refresh()${load}); }
 public function destroy(${m} ${r}) { ${r}->delete(); return response()->noContent(); }
}
`)}
console.log('Generated API files');
