<?php 
    
namespace App\Http\Controllers\Training;
use App\Http\Controllers\Controller;
use App\Http\Requests\Training\ValidateStakeholderStoreRequest;
use App\Http\Requests\Training\ValidateStakeholderUpdateRequest;

class StakeholderController extends Controller {
    private const STAKEHOLDERS = [
        [
            "id" => 1,
            "name" => "Jhon",
            "role" => "backend"
        ],
        [
            "id" => 2,
            "name" => "James",
            "role" => "frontend"
        ],
        [
            "id" => 3,
            "name" => "Ford",
            "role" => "fullstack"
        ]
    ];

    public function index() {
        return response()->json([
            'data' => self::STAKEHOLDERS
        ]);
    }

    public function show(int $stakeholder) {
        foreach(self::STAKEHOLDERS as $record) {

            if ($record["id"] === $stakeholder) return response()->json(["data" => $record]);
        }
        abort(404);
    }

    public function validateStore(ValidateStakeholderStoreRequest $request) {
        return response()->json([
            'data' => $request->validated(),
        ]);
    }

    public function validateUpdate(ValidateStakeholderUpdateRequest $request, int $stakeholder) {
        return response()->json([
            'data' => $request->validated(),
        ]);
    }
    
}