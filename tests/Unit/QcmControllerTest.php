<?php

namespace Tests\Unit;

use App\Http\Controllers\BackOffice\QcmController;
use App\Repositories\QcmRepository;
use Illuminate\Http\Request;
use Mockery;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;

class QcmControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_index_returns_qcms_successfully()
    {
        // Mocking QcmRepository
        $qcmRepositoryMock = Mockery::mock(QcmRepository::class);

        // Creating a sample paginated collection
        $qcms = new LengthAwarePaginator(
            collect([]), // Empty collection for simplicity
            0, // Total number of items
            10, // Items per page
            1 // Current page
        );

        $qcmRepositoryMock->shouldReceive('getAllQcm')
            ->andReturn($qcms);

        // Creating an instance of the controller
        $controller = new QcmController($qcmRepositoryMock);

        // Mocking the Request
        $requestMock = Request::create('/qcms', 'GET', ['paginate' => 1]);

        // Calling the index method
        $response = $controller->index($requestMock);

        // Decoding the JSON response
        $responseData = json_decode($response->getContent(), true);

        // Asserting the response
        $this->assertEquals('Qcm', $responseData['entity']);
        $this->assertEquals('all', $responseData['action']);
        $this->assertEquals('success', $responseData['result']);
        $this->assertIsArray($responseData['data']);
        $this->assertEmpty($responseData['data']); // Since we mocked an empty collection
        $this->assertIsArray($responseData['paginator']);
    }

    
    // Add more test methods for other actions like show, update, deleteQcmAnswer, etc.
}

