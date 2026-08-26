{extends file="layouts/main.tpl"}

{block name="title"}{$post->getTitle()} - Блог{/block}

{block name="content"}
  <h1>{$post->getTitle()}</h1>
    {if $post->getDescription()}
      <div class="description">
          {$post->getDescription()}
      </div>
    {/if}
  <div class="card">
    <div class="meta">
      Дата публикации: {$post->getPublishedAt()|date_format:"%A, %B %e, %Y"}
    </div>
    <div class="meta">
      Категории:
        {foreach from=$categories item=category name=categories}
          <a href="/category/{$category->getId()}">{$category->getName()}</a>{if not $smarty.foreach.categories.last}, {/if}
        {/foreach}
    </div>
      {if $post->getImage()}
        <img src="/uploads/posts/{$post->getImage()}" alt="{$post->getTitle()}">
      {else}
        <img src="https://dummyimage.com/600x400/782fde/1bdbd8.png&text=Image+not+set" alt="{$post->getTitle()}">
      {/if}

    <div>
        {$post->getContent()|nl2br nofilter}
    </div>

    <div class="meta">
      Кол-во просмотров: {$post->getViews()}
    </div>
  </div>
    {if $similarPosts}
      <h2>Похожие статьи</h2>
      <ul class="list">
          {foreach $similarPosts as $similarPost}
            <li>
              <a href="/post/{$similarPost->getId()}">{$similarPost->getTitle()}</a>
            </li>
          {/foreach}
      </ul>
    {/if}
{/block}
