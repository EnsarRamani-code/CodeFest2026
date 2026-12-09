<?php

namespace App\Http\Controllers;

use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDatabaseController extends Controller
{
    public function index(Request $request)
    {
        $tables = [
            'users' => ['label' => 'Accounts', 'columns' => ['id', 'name', 'email', 'location', 'location_tracking_enabled', 'email_verified_at', 'email_two_factor_enabled', 'is_admin', 'is_support_agent', 'is_work_admin', 'is_superadmin', 'credit_balance', 'created_at', 'updated_at'], 'search' => ['id', 'name', 'email', 'location'], 'order' => 'id'],
            'reports' => ['label' => 'Reports', 'columns' => ['id', 'user_id', 'title', 'description', 'category', 'status', 'review_status', 'address', 'latitude', 'longitude', 'reported_by', 'priority', 'image_path', 'reviewed_by', 'reviewed_at', 'moderation_note', 'created_at', 'updated_at'], 'search' => ['id', 'title', 'description', 'category', 'status', 'address'], 'order' => 'id'],
            'report_status_histories' => ['label' => 'Report status history', 'columns' => ['id', 'report_id', 'status', 'created_at'], 'search' => ['id', 'report_id', 'status'], 'order' => 'id'],
            'work_status_updates' => ['label' => 'Work administrator updates', 'columns' => ['id', 'report_id', 'submitted_by', 'status', 'image_path', 'review_status', 'reviewed_by', 'reviewed_at', 'review_note', 'created_at', 'updated_at'], 'search' => ['id', 'report_id', 'submitted_by', 'status', 'review_status', 'review_note'], 'order' => 'id'],
            'resolution_claims' => ['label' => 'Resolution suggestions', 'columns' => ['id', 'report_id', 'user_id', 'description', 'photo_path', 'status', 'reviewed_by', 'reviewed_at', 'moderation_note', 'created_at', 'updated_at'], 'search' => ['id', 'report_id', 'description', 'status'], 'order' => 'id'],
            'credit_transactions' => ['label' => 'Credit history', 'columns' => ['id', 'user_id', 'amount', 'balance_after', 'source_type', 'source_id', 'description', 'created_at', 'updated_at'], 'search' => ['id', 'user_id', 'description', 'source_type'], 'order' => 'id'],
            'shop_items' => ['label' => 'Shop items', 'columns' => ['id', 'name', 'description', 'price_credits', 'available', 'store_name', 'image_url', 'product_url', 'created_at', 'updated_at'], 'search' => ['id', 'name', 'description', 'store_name'], 'order' => 'id'],
            'shop_orders' => ['label' => 'Shop orders', 'columns' => ['id', 'user_id', 'shop_item_id', 'credits_spent', 'euro_value', 'status', 'reviewed_by', 'reviewed_at', 'created_at', 'updated_at'], 'search' => ['id', 'user_id', 'shop_item_id', 'status'], 'order' => 'id'],
            'activity_logs' => ['label' => 'Activity log', 'columns' => ['id', 'actor_user_id', 'event', 'subject_type', 'subject_id', 'changes', 'ip_address', 'user_agent', 'created_at'], 'search' => ['id', 'actor_user_id', 'event', 'subject_type', 'subject_id', 'changes', 'ip_address', 'user_agent'], 'order' => 'id'],
            'support_change_requests' => ['label' => 'Support change requests', 'columns' => ['id', 'support_agent_id', 'target_user_id', 'field', 'old_value', 'new_value', 'status', 'owner_responded_at', 'reviewed_by', 'reviewed_at', 'review_note', 'created_at', 'updated_at'], 'search' => ['id', 'support_agent_id', 'target_user_id', 'field', 'old_value', 'new_value', 'status', 'review_note'], 'order' => 'id'],
            'support_password_change_requests' => ['label' => 'Password-change requests', 'columns' => ['id', 'support_ticket_id', 'support_agent_id', 'target_user_id', 'status', 'responded_at', 'created_at', 'updated_at'], 'search' => ['id', 'support_ticket_id', 'support_agent_id', 'target_user_id', 'status'], 'order' => 'id'],
            'support_tickets' => ['label' => 'Support tickets', 'columns' => ['id', 'user_id', 'subject', 'category', 'message', 'status', 'support_reply', 'replied_by', 'replied_at', 'created_at', 'updated_at'], 'search' => ['id', 'user_id', 'subject', 'category', 'message', 'status', 'support_reply'], 'order' => 'id'],
            'support_tickets' => ['label' => 'Support tickets', 'columns' => ['id', 'user_id', 'subject', 'category', 'message', 'status', 'support_reply', 'replied_by', 'replied_at', 'created_at', 'updated_at'], 'search' => ['id', 'user_id', 'subject', 'category', 'message', 'status', 'support_reply'], 'order' => 'id'],
            'password_reset_tokens' => ['label' => 'Password reset requests', 'columns' => ['email', 'created_at'], 'search' => ['email'], 'order' => 'email'],
            'personal_access_tokens' => ['label' => 'Access tokens', 'columns' => ['id', 'tokenable_type', 'tokenable_id', 'name', 'abilities', 'last_used_at', 'expires_at', 'created_at', 'updated_at'], 'search' => ['id', 'tokenable_type', 'tokenable_id', 'name'], 'order' => 'id'],
            'failed_jobs' => ['label' => 'Failed jobs', 'columns' => ['id', 'uuid', 'connection', 'queue', 'failed_at'], 'search' => ['id', 'uuid', 'connection', 'queue'], 'order' => 'id'],
            'migrations' => ['label' => 'Migrations', 'columns' => ['migration', 'batch'], 'search' => ['migration', 'batch'], 'order' => 'batch'],
        ];
        $table = (string) $request->query('table', 'users');
        if (! array_key_exists($table, $tables)) {
            $table = 'users';
        }
        $term = trim((string) $request->query('q', ''));
        $userTerm = trim((string) $request->query('user_q', ''));
        $definition = $tables[$table];
        $query = DB::table($table)->select($definition['columns']);
        if ($term !== '') {
            $query->where(function (Builder $query) use ($definition, $term) {
                foreach ($definition['search'] as $column) {
                    $query->orWhere($column, 'like', '%'.$term.'%');
                }
            });
        }
        if ($userTerm !== '') {
            $this->applyLinkedUserSearch($query, $table, $userTerm);
        }

        $rows = $query->orderByDesc($definition['order'])->paginate(50)->withQueryString();

        return view('admin.database', [
            'tables' => $tables,
            'selectedTable' => $table,
            'definition' => $definition,
            'term' => $term,
            'userTerm' => $userTerm,
            'rows' => $rows,
        ]);
    }

    private function applyLinkedUserSearch(Builder $query, string $table, string $term): void
    {
        if ($table === 'users') {
            $query->where(fn (Builder $users) => $this->whereUserMatches($users, 'users', $term));

            return;
        }

        if ($table === 'activity_logs') {
            $this->applyActivityLogUserSearch($query, $term);

            return;
        }

        $query->whereExists(function (Builder $subquery) use ($table, $term) {
            $subquery->selectRaw('1')->from('users');
            switch ($table) {
                case 'reports':
                    $subquery->whereColumn('users.id', 'reports.user_id');
                    break;
                case 'resolution_claims':
                case 'shop_orders':
                case 'credit_transactions':
                    $subquery->whereColumn('users.id', $table.'.user_id');
                    break;
                case 'report_status_histories':
                    $subquery->join('reports', 'reports.user_id', '=', 'users.id')
                        ->whereColumn('reports.id', 'report_status_histories.report_id');
                    break;
                case 'support_change_requests':
                    $subquery->where(function (Builder $users) {
                        $users->whereColumn('users.id', 'support_change_requests.target_user_id')
                            ->orWhereColumn('users.id', 'support_change_requests.support_agent_id');
                    });
                    break;
                case 'support_password_change_requests':
                    $subquery->where(function (Builder $users) {
                        $users->whereColumn('users.id', 'support_password_change_requests.target_user_id')
                            ->orWhereColumn('users.id', 'support_password_change_requests.support_agent_id');
                    });
                    break;
                case 'support_tickets':
                    $subquery->where(function (Builder $users) {
                        $users->whereColumn('users.id', 'support_tickets.user_id')
                            ->orWhereColumn('users.id', 'support_tickets.replied_by');
                    });
                    break;
                case 'support_tickets':
                    $subquery->where(function (Builder $users) {
                        $users->whereColumn('users.id', 'support_tickets.user_id')
                            ->orWhereColumn('users.id', 'support_tickets.replied_by');
                    });
                    break;
                case 'password_reset_tokens':
                    $subquery->whereColumn('users.email', 'password_reset_tokens.email');
                    break;
                case 'personal_access_tokens':
                    $subquery->whereColumn('users.id', 'personal_access_tokens.tokenable_id')
                        ->where('personal_access_tokens.tokenable_type', 'App\\Models\\User');
                    break;
                default:
                    $subquery->whereRaw('1 = 0');
            }
            $this->whereUserMatches($subquery, 'users', $term);
        });
    }

    private function applyActivityLogUserSearch(Builder $query, string $term): void
    {
        $query->whereExists(function (Builder $users) use ($term) {
            $users->selectRaw('1')->from('users');
            $this->whereUserMatches($users, 'users', $term);
            $users->whereColumn('users.id', 'activity_logs.actor_user_id');
        });
    }

    private function whereUserMatches(Builder $query, string $table, string $term): void
    {
        $query->where(function (Builder $user) use ($table, $term) {
            $user->where($table.'.name', 'like', '%'.$term.'%')
                ->orWhere($table.'.email', 'like', '%'.$term.'%')
                ->orWhere($table.'.location', 'like', '%'.$term.'%');
            if (ctype_digit($term)) {
                $user->orWhere($table.'.id', (int) $term);
            }
        });
    }
}
