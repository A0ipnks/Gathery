<?php

/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Event> $events
 */
?>
<div class="events index content">
    <h3>イベント一覧</h3>

    <div class="actions">
        <?= $this->Html->link('新しいイベントを作成', ['action' => 'add'], ['class' => 'button float-right']) ?>
    </div>


    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id', 'ID') ?></th>
                    <th><?= $this->Paginator->sort('title', 'タイトル') ?></th>
                    <th><?= $this->Paginator->sort('start_date', '開始日時') ?></th>
                    <th><?= $this->Paginator->sort('end_date', '終了日時') ?></th>
                    <th><?= $this->Paginator->sort('location', '場所') ?></th>
                    <th><?= $this->Paginator->sort('created', '作成日') ?></th>
                    <th class="actions">操作</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($events as $event): ?>
                    <tr>
                        <td><?= $this->Number->format($event->id) ?></td>
                        <td><?= h($event->title) ?></td>
                        <td><?= h($event->start_date) ?></td>
                        <td><?= h($event->end_date) ?></td>
                        <td><?= h($event->location) ?></td>
                        <td><?= h($event->created) ?></td>
                        <td class="actions">
                            <?= $this->Html->link('詳細', ['action' => 'view', $event->id]) ?>
                            <?= $this->Html->link('編集', ['action' => 'edit', $event->id]) ?>
                            <?= $this->Form->postLink('削除', ['action' => 'delete', $event->id], ['confirm' => 'イベント「' . $event->title . '」を削除してもよろしいですか？']) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< 最初') ?>
            <?= $this->Paginator->prev('< 前へ') ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next('次へ >') ?>
            <?= $this->Paginator->last('最後 >>') ?>
        </ul>
        <p><?= $this->Paginator->counter('{{count}}件中 {{current}}件を表示 ({{page}}/{{pages}}ページ)') ?></p>
    </div>
</div>