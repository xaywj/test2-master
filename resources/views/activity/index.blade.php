@extends('app')

@Section('title', 'Activity')

@section('content') 

	<div class="card mt-4 shadow-sm">
		<div class="card-header d-flex justify-content-between align-items-center">
			<h4 class="mb-0">
				<i class="fas fa-tasks me-2"></i>Activity Records
			</h4>
			<a class="btn btn-primary btn-sm" href="{{ route('activity.create') }}">
				<i class="fas fa-plus me-1"></i>Add Activity
			</a>
		</div>
		<div class="card-body p-0">
			@if($activityrecords->count() > 0)
				<div class="table-responsive">
					<table class="table table-hover mb-0">
						<thead>
							<tr>
								<th style="width: 40px;">
									<div class="form-check">
										<input class="form-check-input maincheckbox" type="checkbox" value="">
									</div>
								</th>
								<th>Date</th>
								<th>Cycle</th>
								<th>Activity Type</th>
								<th>Team Code</th>
								<th>Contract</th>
								<th>Outputs</th>
								<th style="width: 100px;" class="text-end">Actions</th>
							</tr>
						</thead>
						<tbody>
							@foreach($activityrecords as $activity)
								<tr>
									<td>
										<div class="form-check">
											<input class="form-check-input singlecheckbox" type="checkbox" name="activity_id[]" value="{{ $activity->activity_id }}" form="{{ $activitycheckboxformname ?? 'deleteactivityform' }}">
										</div>
									</td>
									<td class="text-nowrap">
										<strong>{{ $activity->activity_date->format('jS M Y') }}</strong>
									</td>
									<td>
										<span class="badge bg-secondary">{{ $activity->activity_date->format('M Y') }}</span>
									</td>
									<td>
										<span class="badge bg-info">{{ $activity->activity_type }}</span>
									</td>
									<td>
										<span class="badge bg-primary">{{ $activity->team_code }}</span>
									</td>
									<td>
										<code>{{ $activity->contract_code }}</code>
									</td>
									<td>
										@if($activity->outputs->count() > 0)
											<div class="d-flex flex-column gap-1">
												@foreach($activity->outputs as $output)
													<div class="d-flex justify-content-between align-items-center" style="min-width: 200px;">
														<small class="text-muted">{{ $output->output_type }}:</small>
														<strong>{{ number_format($output->output_value) }}</strong>
													</div>
												@endforeach
											</div>
										@else
											<span class="text-muted">No outputs</span>
										@endif
									</td>
									<td class="text-end">
										<div class="btn-group" role="group">
											<button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" id="dropdownMenuButton{{ $activity->activity_id }}" data-bs-toggle="dropdown" aria-expanded="false">
												<i class="fas fa-ellipsis-v"></i>
											</button>
											<ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton{{ $activity->activity_id }}">
												<li>
													<a class="dropdown-item" href="{{ route('activity.edit', $activity) }}">
														<i class="fas fa-edit me-2"></i>Edit
													</a>
												</li>
												<li>
													<a class="dropdown-item" href="{{ route('activity.clone', $activity) }}">
														<i class="fas fa-copy me-2"></i>Clone
													</a>
												</li>
											</ul>
										</div>
									</td>
								</tr>
							@endforeach
						</tbody>
					</table>
				</div>
			@else
				<div class="text-center py-5">
					<i class="fas fa-inbox fa-3x text-muted mb-3"></i>
					<p class="text-muted mb-0">No activity records found</p>
					<a href="{{ route('activity.create') }}" class="btn btn-primary mt-3">
						<i class="fas fa-plus me-1"></i>Create Your First Activity
					</a>
				</div>
			@endif
		</div>
	</div>

@endsection