<?php

namespace Tests\Unit;

use App\Http\Controllers\BackOffice\DiplomaController;
use App\Repositories\DiplomaRepository;
use Illuminate\Http\Request;
use Mockery;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;

class DiplomaControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_index_returns_diplomas_successfully()
    {
        // Mocking DiplomaRepository
        $diplomaRepositoryMock = Mockery::mock(DiplomaRepository::class);

        // Creating a sample paginated collection
        $diplomas = new LengthAwarePaginator(
            collect([]), // Empty collection for simplicity
            0, // Total number of items
            10, // Items per page
            1 // Current page
        );

        $diplomaRepositoryMock->shouldReceive('getAllDiploma')
            ->andReturn($diplomas);

        // Creating an instance of the controller
        $controller = new DiplomaController($diplomaRepositoryMock);

        // Mocking the Request
        $requestMock = Request::create('/diplomas', 'GET', ['paginate' => 1]);

        // Calling the index method
        $response = $controller->index($requestMock);

        // Decoding the JSON response
        $responseData = json_decode($response->getContent(), true);

        // Asserting the response
        $this->assertEquals('Diploma', $responseData['entity']);
        $this->assertEquals('all', $responseData['action']);
        $this->assertEquals('success', $responseData['result']);
        $this->assertIsArray($responseData['data']);
        $this->assertEmpty($responseData['data']);
        $this->assertIsArray($responseData['paginator']);
    }

}