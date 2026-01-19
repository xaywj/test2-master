@extends('app')

@Section('title', 'Clone Activity')

@section('content')

	<div class="card mt-4 shadow-sm">
		<div class="card-header">
			<h4 class="mb-0">
				<i class="fas fa-copy me-2"></i>Clone Activity
			</h4>
		</div>
		<div class="card-body">
			<div class="alert alert-info d-flex align-items-center" role="alert">
				<i class="fas fa-info-circle me-2"></i>
				<div>
					<strong>Clone Activity:</strong> You can edit any information before saving. All fields are pre-filled with the original activity data.
				</div>
			</div>

			@if ($errors->any())
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<strong><i class="fas fa-exclamation-triangle me-2"></i>Please fix the following errors:</strong>
					<ul class="mb-0 mt-2">
						@foreach ($errors->all() as $error)
							<li>{{ $error }}</li>
						@endforeach
					</ul>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
			@endif

			<form method="post" action="{{ route('activity.storeClone') }}" id="activityform">
				@csrf

				<div class="row mb-4">
					<div class="col-md-6">
						<label for="task_code" class="form-label">Task Code <span class="text-danger">*</span></label>
						<input type="text" name="task_code" id="task_code" class="form-control" placeholder="e.g. HT-001" value="{{ old('task_code', $activity->task_code) }}" required>
					</div>
					<div class="col-md-6">
						<label for="activity_date" class="form-label">Activity Date <span class="text-danger">*</span></label>
						<input type="date" name="activity_date" id="activity_date" class="form-control" value="{{ old('activity_date', $activity->activity_date->format('Y-m-d')) }}" required>
					</div>
				</div>

				<div class="row mb-4">
					<div class="col-md-4">
						<label for="team_code" class="form-label">Team Code <span class="text-danger">*</span></label>
						<select class="form-select" name="team_code" id="team_code" required>
							<option value="">Select Team</option>
							<option value="MT-01" @if(old('team_code', $activity->team_code) == 'MT-01') selected @endif>MT-01</option>
							<option value="MT-02" @if(old('team_code', $activity->team_code) == 'MT-02') selected @endif>MT-02</option>
							<option value="MT-03" @if(old('team_code', $activity->team_code) == 'MT-03') selected @endif>MT-03</option>
							<option value="MT-04" @if(old('team_code', $activity->team_code) == 'MT-04') selected @endif>MT-04</option>
						</select>
					</div>
					<div class="col-md-4">
						<label for="contract_code" class="form-label">Contract <span class="text-danger">*</span></label>
						<select class="form-select" name="contract_code" id="contract_code" required>
							<option value="">Select Contract</option>
							<option value="ABC123" @if(old('contract_code', $activity->contract_code) == 'ABC123') selected @endif>ABC123</option>
							<option value="ABC456" @if(old('contract_code', $activity->contract_code) == 'ABC456') selected @endif>ABC456</option>
							<option value="DEF123" @if(old('contract_code', $activity->contract_code) == 'DEF123') selected @endif>DEF123</option>
							<option value="DEF456" @if(old('contract_code', $activity->contract_code) == 'DEF456') selected @endif>DEF456</option>
						</select>
					</div>
					<div class="col-md-4">
						<label for="activity_type" class="form-label">Activity Type <span class="text-danger">*</span></label>
						<select class="form-select" name="activity_type" id="activity_type" required>
							<option value="">Select Type</option>
							<option value="ODOL" @if(old('activity_type', $activity->activity_type) == 'ODOL') selected @endif>ODOL</option>
							<option value="Linear" @if(old('activity_type', $activity->activity_type) == 'Linear') selected @endif>Linear</option>
							<option value="Full Excavation" @if(old('activity_type', $activity->activity_type) == 'Full Excavation') selected @endif>Full Excavation</option>
						</select>
					</div>
				</div>

				<hr class="my-4">

				<h5 class="mb-3"><i class="fas fa-chart-bar me-2"></i>Outputs</h5>
				<div class="row mb-4">
					<div class="col-md-4">
						<label for="output_area" class="form-label">Area Cleared (SQM) <span class="text-danger">*</span></label>
						<input class="form-control" type="number" name="outputs[Area Cleared (SQM)]" id="output_area" value="{{ old('outputs')['Area Cleared (SQM)'] ?? $activity->outputs->where('output_type', 'Area Cleared (SQM)')->first()?->output_value ?? null }}" min="0" step="0.01" required>
					</div>
					<div class="col-md-4">
						<label for="output_deminers" class="form-label">No. Deminers <span class="text-danger">*</span></label>
						<input class="form-control" type="number" name="outputs[Num Deminers]" id="output_deminers" value="{{ old('outputs')['Num Deminers'] ?? $activity->outputs->where('output_type', 'Num Deminers')->first()?->output_value ?? null }}" min="0" required>
					</div>
					<div class="col-md-4">
						<label for="output_minutes" class="form-label">Minutes Worked <span class="text-danger">*</span></label>
						<input class="form-control" type="number" name="outputs[Minutes Worked]" id="output_minutes" value="{{ old('outputs')['Minutes Worked'] ?? $activity->outputs->where('output_type', 'Minutes Worked')->first()?->output_value ?? null }}" min="0" required>
					</div>
				</div>

				<div class="d-flex justify-content-end gap-2 mt-4">
					<a href="{{ route('activity.index') }}" class="btn btn-secondary">
						<i class="fas fa-times me-1"></i>Cancel
					</a>
					<button type="submit" class="btn btn-success">
						<i class="fas fa-copy me-1"></i>Clone & Save
					</button>
				</div>
			</form>
		</div>
	</div>

@endsection
