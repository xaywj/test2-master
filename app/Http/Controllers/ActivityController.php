<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Activity;

class ActivityController extends Controller
{

	public function index(Request $request) {
		// ใช้ eager loading เพื่อลดจำนวน queries
		$activityrecords = Activity::with('outputs')->orderBy('activity_date', 'desc')->get();

		return view('activity.index', compact('activityrecords'));
	}

	public function create(Request $request) {
		// รองรับการ clone จาก route parameter (สำหรับ backward compatibility)
		$activity = null;
		if ($request->has('task')) {
			$activity = Activity::with('outputs')->find($request->task);
		}

		return view('activity.create', compact('activity'));
	}

	/**
	 * บันทึก activity ใหม่
	 */
	public function store(Request $request) {
		$validated = $this->validateActivity($request);

		$activity = Activity::create([
			'task_code' => $validated['task_code'],
			'activity_date' => $validated['activity_date'],
			'team_code' => $validated['team_code'],
			'activity_type' => $validated['activity_type'],
			'contract_code' => $validated['contract_code'],
		]);

		$this->saveActivityOutputs($activity, $validated['outputs']);

		return redirect()->route('activity.index')->with('status', 'Activity record created successfully');
	}

	/**
	 * แสดงหน้าแก้ไข activity
	 */
	public function edit(Activity $activity) {
		$activity->load('outputs');
		return view('activity.edit', compact('activity'));
	}

	/**
	 * อัปเดต activity
	 */
	public function update(Request $request, Activity $activity) {

		$validated = $this->validateActivity($request);

		$activity->update([
			'task_code' => $validated['task_code'],
			'activity_date' => $validated['activity_date'],
			'team_code' => $validated['team_code'],
			'activity_type' => $validated['activity_type'],
			'contract_code' => $validated['contract_code'],
		]);

		$this->saveActivityOutputs($activity, $validated['outputs'], true);

		return redirect()->route('activity.index')->with('status', 'Activity record updated successfully');
	}

	/**
	 * แสดงหน้า clone activity โดยโหลดข้อมูลจาก activity ที่ต้องการ clone
	 * ผู้ใช้สามารถแก้ไขข้อมูลก่อนบันทึก
	 */
	public function clone(Activity $activity) {
		$activity->load('outputs');
		return view('activity.clone', compact('activity'));
	}

	/**
	 * บันทึก activity ที่ clone ใหม่
	 */
	public function storeClone(Request $request) {
		$validated = $this->validateActivity($request);

		$activity = Activity::create([
			'task_code' => $validated['task_code'],
			'activity_date' => $validated['activity_date'],
			'team_code' => $validated['team_code'],
			'activity_type' => $validated['activity_type'],
			'contract_code' => $validated['contract_code'],
		]);

		$this->saveActivityOutputs($activity, $validated['outputs']);

		return redirect()->route('activity.index')->with('status', 'Activity record cloned successfully');
	}

	/**
	 * Validate activity data
	 * 
	 * @param Request $request
	 * @return array
	 */
	private function validateActivity(Request $request): array {
		return $request->validate([
			'task_code' => 'required|string|max:255',
			'activity_date' => 'required|date',
			'team_code' => 'required|string|max:255',
			'activity_type' => 'required|string|max:255',
			'contract_code' => 'required|string|max:255',
			'outputs.*' => 'required|numeric|min:0',
		]);
	}

	/**
	 * บันทึก activity outputs
	 * 
	 * @param Activity $activity
	 * @param array $outputs
	 * @param bool $updateExisting ใช้ updateOrCreate แทน create
	 * @return void
	 */
	private function saveActivityOutputs(Activity $activity, array $outputs, bool $updateExisting = false): void {
		foreach ($outputs as $key => $value) {
			if ($updateExisting) {
				$activity->outputs()->updateOrCreate(
					['output_type' => $key],
					['output_value' => $value]
				);
			} else {
				$activity->outputs()->create([
					'output_type' => $key,
					'output_value' => $value,
				]);
			}
		}
	}

}