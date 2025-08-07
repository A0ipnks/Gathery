<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Event $event
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading">操作</h4>
            <?= $this->Html->link('イベントを編集', ['action' => 'edit', $event->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink('イベントを削除', ['action' => 'delete', $event->id], ['confirm' => 'イベント「' . h($event->title) . '」を削除してもよろしいですか？', 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link('イベント一覧', ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link('新しいイベント', ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="events view content">
            <h3><?= h($event->title) ?></h3>
            <table>
                <tr>
                    <th>タイトル</th>
                    <td><?= h($event->title) ?></td>
                </tr>
                <tr>
                    <th>場所</th>
                    <td><?= h($event->location) ?></td>
                </tr>
                <tr>
                    <th>ID</th>
                    <td><?= $this->Number->format($event->id) ?></td>
                </tr>
                <tr>
                    <th>開始日時</th>
                    <td><?= h($event->start_date) ?></td>
                </tr>
                <tr>
                    <th>終了日時</th>
                    <td><?= h($event->end_date) ?></td>
                </tr>
                <tr>
                    <th>作成日</th>
                    <td><?= h($event->created) ?></td>
                </tr>
                <tr>
                    <th>更新日</th>
                    <td><?= h($event->modified) ?></td>
                </tr>
            </table>
            <?php if (!empty($event->description)): ?>
            <div class="text">
                <strong>説明</strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($event->description)); ?>
                </blockquote>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>