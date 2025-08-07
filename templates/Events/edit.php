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
            <?= $this->Form->postLink(
                '削除',
                ['action' => 'delete', $event->id],
                ['confirm' => 'イベント「' . h($event->title) . '」を削除してもよろしいですか？', 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link('イベント一覧', ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="events form content">
            <?= $this->Form->create($event) ?>
            <fieldset>
                <legend>イベントを編集</legend>
                <?php
                    echo $this->Form->control('title', [
                        'required' => true,
                        'label' => 'タイトル',
                        'placeholder' => 'イベント名を入力してください'
                    ]);
                    echo $this->Form->control('description', [
                        'type' => 'textarea',
                        'rows' => 4,
                        'label' => '説明',
                        'placeholder' => 'イベントの詳細を入力してください'
                    ]);
                    echo $this->Form->control('start_date', [
                        'type' => 'datetime-local',
                        'required' => true,
                        'label' => '開始日時'
                    ]);
                    echo $this->Form->control('end_date', [
                        'type' => 'datetime-local',
                        'label' => '終了日時（任意）'
                    ]);
                    echo $this->Form->control('location', [
                        'label' => '場所',
                        'placeholder' => 'イベントの場所を入力してください'
                    ]);
                ?>
            </fieldset>
            <?= $this->Form->button('更新', ['class' => 'button']) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>