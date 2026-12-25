<span class="badge text-bg-{{ ['upcoming' => 'info', 'ongoing' => 'warning', 'finished' => 'success'][$contest->status] }}">{{ \App\Models\Contest::STATUSES[$contest->status] }}</span>
