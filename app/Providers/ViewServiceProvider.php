use Illuminate\Support\Facades\View;
use App\Models\Borrow;
use App\Models\BookSuggestion;

public function boot()
{
    View::composer('layouts.app', function ($view) {

        $pendingSuggestions = BookSuggestion::where('status','pending')->count();

        $overdueBooks = Borrow::where('status','active')
            ->where('due_date','<',now())
            ->count();

        $dueTodayBooks = Borrow::where('status','active')
            ->whereDate('due_date',today())
            ->count();

        $view->with(compact(
            'pendingSuggestions',
            'overdueBooks',
            'dueTodayBooks'
        ));
    });
}
