<?php

namespace App\Console\Commands;

use App\Models\ArticleView;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class DailySiteStatistics extends Command
{
    // Название команды для запуска через Artisan
    protected $signature = 'statistics:daily';

    // Описание команды
    protected $description = 'Отправка ежедневной статистики модераторам';

    // Основная логика выполнения команды
    public function handle(): int
    {
        // Получаем текущую дату
        $today = now()->toDateString();

        // Подсчитываем просмотры статей за сегодня
        $viewsCount = ArticleView::whereDate(
            'created_at',
            $today
        )->count();

        // Подсчитываем новые комментарии за сегодня
        $commentsCount = Comment::whereDate(
            'created_at',
            $today
        )->count();

        // Получаем всех пользователей с ролью модератора
        $moderators = User::whereHas('role', function ($query) {

            $query->where('name', 'moderator');

        })->get();

        // Проверяем наличие модераторов
        if ($moderators->isEmpty()) {

            $this->warn('Модераторы не найдены');

            return Command::FAILURE;
        }

        // Формируем текст электронного письма
        $report = "Статистика сайта за {$today}\n\n";

        $report .= "Количество просмотров статей: {$viewsCount}\n";

        $report .= "Количество новых комментариев: {$commentsCount}\n";

        $failed = false;

        // Отправляем отчёт каждому модератору
        foreach ($moderators as $moderator) {

            try {

                Mail::raw($report, function ($message) use ($moderator, $today) {

                    $message->to($moderator->email);

                    $message->subject(
                        "Статистика сайта за {$today}"
                    );

                });

                $this->info(
                    'Отчёт успешно отправлен модератору'
                );

            } catch (TransportExceptionInterface $error) {

                // Записываем ошибку в журнал Laravel
                report($error);

                $this->error('Ошибка отправки отчёта');

                $failed = true;
            }
        }

        // Выводим статистику в терминал
        $this->info("Просмотров статей: {$viewsCount}");

        $this->info("Новых комментариев: {$commentsCount}");

        return $failed
            ? Command::FAILURE
            : Command::SUCCESS;
    }
}
