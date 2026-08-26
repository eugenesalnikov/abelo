{extends file="layouts/main.tpl"}

{block name="title"}{$post->getTitle()} - Blog{/block}

{block name="content"}
  <h1>{$post->getTitle()}</h1>
    {if $post->getDescription()}
      <div class="description">
          {$post->getDescription()}
      </div>
    {/if}
  <div class="card">
      {if $post->getImage()}
        <img src="/uploads/posts/{$post->getImage()}" alt="{$post->getTitle()}">
      {else}
        <img src="https://dummyimage.com/600x400/782fde/1bdbd8.png&text=Image+not+set" alt="{$post->getTitle()}">
      {/if}

    <div>
        {$post->getContent()}
    </div>

    <div class="meta">
      Published at: {$post->getPublishedAt()|date_format:"%A, %B %e, %Y"}
    </div>
    <div class="meta">
      Views: {$post->getViews()}
    </div>
  </div>
    {if $similarPosts}
      <h2>Similar posts</h2>
      <ul class="list">
          {foreach $similarPosts as $similarPost}
            <li>
              <a href="/post/{$similarPost->getId()}">{$similarPost->getTitle()}</a>
            </li>
          {/foreach}
      </ul>
    {/if}
{/block}
