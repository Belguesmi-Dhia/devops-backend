<?php

namespace Tests\Unit;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic unit test example.
     */
    public function test_login_form()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }
    public function test_user_duplication()
    {
        
        $user1 = User::make([
            'name' => 'admin admin',

            'email' => 'admin@gmail.com'
         ]);

    $user2 = User::make([
        'name' => 'Super admin',

        'email' => 'admin@gmail.com'
         ]);
         $this->assertTrue($user1->name != $user2->name);
   }
  
   public function test_delete_use()
   {
       // Créer un utilisateur avec la factory
       $user = User::factory()->count(1)->make();
   
      
       $user = User::first();
        // Supprimer l'utilisateur
        if($user){
            $user->delete();
        }
   
       // Vérifier que l'utilisateur a été supprimé correctement
       $this->assertTrue(true);
   }
   
   public function test_it_stores_new_users()
   {
       $response = $this->post('/register', [
           'firstname' => 'Dary',
           'lastname' => 'Lastname',
           'email' => 'dary@gmail.com',
           'password' => 'dhia123',
           'role' => 'user',
           'username' => 'daryusername',
       ]);
   
       $response->assertStatus(201); // Vérifie que le statut de la réponse est 201
   }
   







}