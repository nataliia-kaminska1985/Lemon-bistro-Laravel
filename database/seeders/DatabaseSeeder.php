<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Dish;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- STEP 1: CREATE CATEGORIES IN PROFESSIONAL ORDER ---
        $appetizers = Category::create(['name' => 'Appetizers & Starters']);
        $salads = Category::create(['name' => 'Salads']);
        $mainDishes = Category::create(['name' => 'Main Courses']);
        $desserts = Category::create(['name' => 'Desserts']);
        $drinks = Category::create(['name' => 'Beverages']);

        // --- STEP 2: ADD DISHES BY CATEGORIES ---

        // ==========================================
        // 1. APPETIZERS & STARTERS
        // ==========================================
        Dish::create([
            'name' => 'Classic Tomato Bruschetta',
            'description' => 'Toasted artisan bread topped with diced ripe tomatoes, fresh mozzarella, garlic, basil, and a drizzle of extra virgin olive oil.',
            'price' => 11.00,
            'image' => 'Tomato-Bruschetta.jpeg',
            'category_id' => $appetizers->id
        ]);

        Dish::create([
            'name' => 'Mediterranean Antipasto Platter',
            'description' => 'A grand selection of fresh burrata cheese, roasted cherry tomatoes, marinated olives, artichoke hearts, prosciuttos, and crispy crostini.',
            'price' => 28.00,
            'image' => 'Antipasto-Platter.jpeg',
            'category_id' => $appetizers->id
        ]);

        Dish::create([
            'name' => 'Glazed Chicken Skewers',
            'description' => 'Tender, juicy chicken skewers grilled to perfection and coated in a sweet savory glaze, served with creamy dipping sauces.',
            'price' => 16.00,
            'image' => 'Chichen-Swkewers.jpeg',
            'category_id' => $appetizers->id
        ]);


        // ==========================================
        // 2. SALADS
        // ==========================================
        Dish::create([
            'name' => 'Traditional Greek Salad',
            'description' => 'Crisp cucumbers, juicy tomatoes, sweet red onions, kalamata olives, and premium feta cheese seasoned with wild oregano.',
            'price' => 14.00,
            'image' => 'Salat-Greek.jpeg',
            'category_id' => $salads->id
        ]);

        Dish::create([
            'name' => 'Classic Caprese Salad',
            'description' => 'Slices of vine-ripened tomatoes and creamy buffalo mozzarella arranged with fresh basil leaves and a sweet balsamic glaze reduction.',
            'price' => 15.00,
            'image' => 'Salat-Caprese.jpeg',
            'category_id' => $salads->id
        ]);


        // ==========================================
        // 3. MAIN COURSES (PASTA & MORE)
        // ==========================================
        Dish::create([
            'name' => 'Rich Tomato & Basil Fettuccine',
            'description' => 'Classic Italian egg pasta tossed in a rich, slow-simmered marinara sauce, garnished with aromatic basil and freshly grated Parmesan.',
            'price' => 19.00,
            'image' => 'Fettuccine-Tomato.jpeg',
            'category_id' => $mainDishes->id
        ]);

        Dish::create([
            'name' => 'Creamy Lemon Spinach Spaghetti',
            'description' => 'Silky, velvety cream sauce infused with fresh lemon zest and baby spinach, beautifully coating perfectly al dente pasta ribbons.',
            'price' => 21.00,
            'image' => 'Spagetti-Spinach.jpeg',
            'category_id' => $mainDishes->id
        ]);

        Dish::create([
            'name' => 'Seafood Fettuccine Marinara',
            'description' => 'Premium pasta served with succulent king prawns and mussels simmered in a robust, garlic-infused tomato seafood reduction sauce.',
            'price' => 24.00,
            'image' => 'Fettuccine-Marina.jpeg',
            'category_id' => $mainDishes->id
        ]);

        Dish::create([
            'name' => 'Classic Spaghetti Alla Carbonara',
            'description' => 'Traditional Roman style pasta featuring crispy guanciale, egg yolks, plenty of Pecorino Romano cheese, and freshly cracked black pepper.',
            'price' => 22.00,
            'image' => 'Spaghetti-Carbonara.jpeg',
            'category_id' => $mainDishes->id
        ]);

        Dish::create([
            'name' => 'Artisan Ricotta Ravioli',
            'description' => 'Handmade ravioli pockets stuffed with creamy ricotta cheese filling, served in a delicate melted butter and fresh sage leaf sauce.',
            'price' => 24.00,
            'image' => 'Ravioli-Ricotta.jpeg',
            'category_id' => $mainDishes->id
        ]);

        Dish::create([
            'name' => 'Baked Cannelloni Al Forno',
            'description' => 'Large pasta tubes stuffed with a savory spinach and meat filling, baked under a rich layers of tomato marinara and bubbly melted mozzarella.',
            'price' => 25.00,
            'image' => 'Cannelloni.jpeg',
            'category_id' => $mainDishes->id
        ]);


        // ==========================================
        // 4. DESSERTS
        // ==========================================
        Dish::create([
            'name' => 'Signature Lemon Cheesecake',
            'description' => 'A heavenly creamy, dense New York style cheesecake on a buttery crust, finished with a rich, vibrant lemon curd glaze and fresh mint.',
            'price' => 14.00,
            'image' => 'Lemon-Cheesecake.jpeg',
            'category_id' => $desserts->id
        ]);

        Dish::create([
            'name' => 'Pistachio & Raspberry Mousse Cake',
            'description' => 'An elegant dessert combining a smooth pistachio mousse layer with a bright raspberry jelly confit on a dark chocolate cookie base.',
            'price' => 16.00,
            'image' => 'Pist_Raspb-Cheesecake.jpeg',
            'category_id' => $desserts->id
        ]);

        Dish::create([
            'name' => 'Amalfi Lemon Sorbet',
            'description' => 'Intensely refreshing, Zesty Italian iced sorbet crafted from organic lemons and served elegantly inside a frozen whole lemon shell.',
            'price' => 12.00,
            'image' => 'Sorbet.jpeg',
            'category_id' => $desserts->id
        ]);

        Dish::create([
            'name' => 'Zesty Lemon Tiramisu',
            'description' => 'A beautiful summer twist on the classic Italian dessert, featuring ladyfingers soaked in sweet lemon syrup layered with fluffy mascarpone cream.',
            'price' => 15.00,
            'image' => 'Tiramisu.jpeg',
            'category_id' => $desserts->id
        ]);


        // ==========================================
        // 5. BEVERAGES
        // ==========================================
        Dish::create([
            'name' => 'Handcrafted Iced Lemon Tea',
            'description' => 'Chilled premium black tea brewed with fresh lemon juice, honey, plenty of ice cubes, and slapped aromatic mint leaves.',
            'price' => 7.00,
            'image' => 'Lemon-Tea.jpeg',
            'category_id' => $drinks->id
        ]);
    }
}
