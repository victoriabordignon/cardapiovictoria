<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CardapioSeeder extends Seeder
{
    public function run(): void
    {
        $restaurant = User::query()->firstOrCreate(
            ['email' => 'bistro-aurora@cardapio.test'],
            ['name' => 'Bistrô Aurora', 'password' => Str::password(48)],
        );

        $categories = collect(['Entradas', 'Pratos principais', 'Sobremesas', 'Bebidas'])
            ->mapWithKeys(fn ($name) => [$name => Category::query()->firstOrCreate([
                'user_id' => $restaurant->id,
                'name' => $name,
            ])]);

        $dishes = [
            [
                'category' => 'Entradas',
                'name' => 'Bruschetta de tomate confit',
                'description' => 'Pão de fermentação natural tostado, tomates lentamente confitados, manjericão fresco e um fio de azeite extravirgem.',
                'price' => '32.00',
                'preparation_minutes' => 18,
                'ingredients' => 'Pão de fermentação natural, tomate italiano, alho, manjericão, azeite extravirgem e flor de sal.',
                'allergens' => 'Contém glúten. Pode conter traços de leite.',
                'preparation_instructions' => "1. Confite os tomates em azeite com alho em fogo baixo até ficarem macios.\n2. Fatie e toste o pão até dourar dos dois lados.\n3. Disponha os tomates sobre as fatias, finalize com manjericão e flor de sal.",
                'image_url' => 'https://images.unsplash.com/photo-1572695157366-5e585ab2b69f?auto=format&fit=crop&w=1200&q=85',
            ],
            [
                'category' => 'Entradas',
                'name' => 'Burrata com folhas e pêssego',
                'description' => 'Burrata cremosa servida com folhas delicadas, pêssegos grelhados, mel de abelhas e redução balsâmica.',
                'price' => '48.00',
                'preparation_minutes' => 15,
                'ingredients' => 'Burrata, rúcula, agrião, pêssego, mel, aceto balsâmico, azeite e pimenta-do-reino.',
                'allergens' => 'Contém leite.',
                'preparation_instructions' => "1. Grelhe as fatias de pêssego até caramelizarem levemente.\n2. Tempere as folhas com azeite, sal e pimenta.\n3. Sirva com a burrata ao centro, pêssego morno, mel e redução balsâmica.",
                'image_url' => 'https://images.unsplash.com/photo-1608039829572-78524f79c4c7?auto=format&fit=crop&w=1200&q=85',
            ],
            [
                'category' => 'Pratos principais',
                'name' => 'Risoto de cogumelos e parmesão',
                'description' => 'Arroz arbóreo cremoso com cogumelos salteados, parmesão curado e perfume de tomilho fresco.',
                'price' => '68.00',
                'preparation_minutes' => 35,
                'ingredients' => 'Arroz arbóreo, shiitake, shimeji, caldo de legumes, vinho branco, parmesão, manteiga, cebola e tomilho.',
                'allergens' => 'Contém leite. Preparado com vinho.',
                'preparation_instructions' => "1. Refogue a cebola na manteiga e acrescente o arroz.\n2. Adicione o vinho e mexa até evaporar; incorpore o caldo quente aos poucos.\n3. Salteie os cogumelos separadamente e misture ao arroz al dente.\n4. Finalize com parmesão, manteiga e tomilho.",
                'image_url' => 'https://images.unsplash.com/photo-1476124369491-e7addf5db371?auto=format&fit=crop&w=1200&q=85',
            ],
            [
                'category' => 'Pratos principais',
                'name' => 'Ravioli artesanal de ricota',
                'description' => 'Massa fresca recheada com ricota e espinafre, envolvida em molho de manteiga e sálvia.',
                'price' => '64.00',
                'preparation_minutes' => 30,
                'ingredients' => 'Farinha de trigo, ovos, ricota, espinafre, parmesão, manteiga, sálvia e noz-moscada.',
                'allergens' => 'Contém glúten, ovos e leite.',
                'preparation_instructions' => "1. Misture farinha e ovos até formar uma massa lisa; descanse por 20 minutos.\n2. Recheie os discos com ricota, espinafre e parmesão e feche bem as bordas.\n3. Cozinhe em água salgada até os raviolis subirem à superfície.\n4. Doure a manteiga com sálvia e envolva a massa antes de servir.",
                'image_url' => 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=1200&q=85',
            ],
            [
                'category' => 'Pratos principais',
                'name' => 'Salmão grelhado com legumes',
                'description' => 'Filé de salmão grelhado no ponto, acompanhado de legumes da estação e molho cítrico de ervas.',
                'price' => '82.00',
                'preparation_minutes' => 28,
                'ingredients' => 'Salmão, abobrinha, cenoura, ervilha-torta, limão-siciliano, dill, azeite e pimenta.',
                'allergens' => 'Contém peixe.',
                'preparation_instructions' => "1. Tempere o salmão com sal, pimenta e raspas de limão.\n2. Grelhe com a pele para baixo até ficar crocante e vire para finalizar.\n3. Salteie os legumes em azeite, preservando a textura.\n4. Sirva com molho de limão e dill fresco.",
                'image_url' => 'https://images.unsplash.com/photo-1467003909585-2f8a72700288?auto=format&fit=crop&w=1200&q=85',
            ],
            [
                'category' => 'Pratos principais',
                'name' => 'Nhoque de batata ao sugo',
                'description' => 'Nhoque macio feito na casa, servido com molho de tomates maduros e parmesão ralado na hora.',
                'price' => '58.00',
                'preparation_minutes' => 32,
                'ingredients' => 'Batata, farinha de trigo, ovo, tomate italiano, alho, manjericão e parmesão.',
                'allergens' => 'Contém glúten, ovos e leite.',
                'preparation_instructions' => "1. Asse as batatas até ficarem macias, descasque e passe pelo espremedor.\n2. Incorpore ovo e farinha delicadamente, modele os nhoques e corte.\n3. Cozinhe em água fervente até subirem.\n4. Aqueça o molho de tomate com manjericão e sirva com parmesão.",
                'image_url' => 'https://images.unsplash.com/photo-1555949258-eb67b1ef0ceb?auto=format&fit=crop&w=1200&q=85',
            ],
            [
                'category' => 'Pratos principais',
                'name' => 'Polenta cremosa com ragu',
                'description' => 'Polenta de milho cozida lentamente, coberta por ragu de carne bovina e parmesão.',
                'price' => '72.00',
                'preparation_minutes' => 55,
                'ingredients' => 'Fubá, caldo de legumes, manteiga, parmesão, carne bovina, tomate, cebola, cenoura e vinho tinto.',
                'allergens' => 'Contém leite. Preparado com vinho.',
                'preparation_instructions' => "1. Doure a carne em cubos e reserve.\n2. Refogue cebola e cenoura, junte o tomate, a carne e o vinho; cozinhe lentamente até desfiar.\n3. Cozinhe o fubá no caldo, mexendo sempre até ficar cremoso.\n4. Finalize a polenta com manteiga e parmesão e cubra com o ragu.",
                'image_url' => 'https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=1200&q=85',
            ],
            [
                'category' => 'Sobremesas',
                'name' => 'Tiramisù da casa',
                'description' => 'Camadas delicadas de creme de mascarpone e biscoito embebido em café, finalizadas com cacau.',
                'price' => '28.00',
                'preparation_minutes' => 25,
                'ingredients' => 'Mascarpone, ovos pasteurizados, açúcar, biscoito champagne, café espresso e cacau.',
                'allergens' => 'Contém leite, ovos e glúten. Contém cafeína.',
                'preparation_instructions' => "1. Bata as gemas pasteurizadas com açúcar até obter um creme claro e incorpore o mascarpone.\n2. Umedeça rapidamente os biscoitos no espresso frio.\n3. Monte camadas de biscoito e creme e refrigere por pelo menos 4 horas.\n4. Polvilhe cacau pouco antes de servir.",
                'image_url' => 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?auto=format&fit=crop&w=1200&q=85',
            ],
            [
                'category' => 'Sobremesas',
                'name' => 'Panna cotta de baunilha',
                'description' => 'Creme italiano de baunilha com calda artesanal de frutas vermelhas da estação.',
                'price' => '26.00',
                'preparation_minutes' => 20,
                'ingredients' => 'Creme de leite, leite, açúcar, baunilha, gelatina e frutas vermelhas.',
                'allergens' => 'Contém leite.',
                'preparation_instructions' => "1. Hidrate a gelatina em água fria.\n2. Aqueça creme, leite, açúcar e baunilha sem deixar ferver; dissolva a gelatina.\n3. Distribua em taças e refrigere até firmar.\n4. Cozinhe as frutas vermelhas com um pouco de açúcar e sirva a calda fria sobre a panna cotta.",
                'image_url' => 'https://images.unsplash.com/photo-1488477181946-6428a0291777?auto=format&fit=crop&w=1200&q=85',
            ],
            [
                'category' => 'Bebidas',
                'name' => 'Limonada siciliana com hortelã',
                'description' => 'Limões-sicilianos espremidos na hora, hortelã fresca e água com gás, servidos bem gelados.',
                'price' => '18.00',
                'preparation_minutes' => 5,
                'ingredients' => 'Limão-siciliano, hortelã, água com gás, açúcar e gelo.',
                'allergens' => 'Sem alergênicos declarados.',
                'preparation_instructions' => "1. Esprema os limões e coe o suco.\n2. Dissolva o açúcar em um pouco de água fria.\n3. Misture o suco, a água com gás e o gelo.\n4. Finalize com folhas de hortelã e uma rodela de limão.",
                'image_url' => 'https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=1200&q=85',
            ],
        ];

        foreach ($dishes as $dish) {
            $category = $categories->get($dish['category']);
            unset($dish['category']);

            Product::query()->updateOrCreate(
                ['user_id' => $restaurant->id, 'name' => $dish['name']],
                [...$dish, 'category_id' => $category->id, 'is_available' => true],
            );
        }
    }
}
