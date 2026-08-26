{extends file="layouts/main.tpl"}

{block name="title"}{$post->getTitle()} - Blog{/block}

{block name="content"}
    <h1>{$post->getTitle()}</h1>
    {if $post->getDescription()}
        <p>{$post->getDescription()}</p>
    {/if}
    <div class="post">
        <div class="post-image">
            {if $post->getImage()}
                <img src="/uploads/posts/{$post->getImage()}" alt="{$post->getTitle()}">
            {else}
                <img src="https://dummyimage.com/600x400/782fde/1bdbd8.png&text=Image+not+set" alt="{$post->getTitle()}">
            {/if}
        </div>
        <div class="post-content">
            {$post->getContent()}
        </div>
        <div class="post-published-at">
            Published at: {$post->getPublishedAt()|date_format:"%A, %B %e, %Y"}
        </div>
        <div class="post-views">
            Views: {$post->getViews()}
        </div>
    </div>
    {if $similarPosts}
        <div class="similar">
            <h3>Similar posts:</h3>
            <ul class="similar-list">
                {foreach $similarPosts as $similarPost}
                    <li>
                        <a href="/post/{$similarPost->getId()}">{$similarPost->getTitle()}</a>
                    </li>
                {/foreach}
            </ul>
        </div>
    {/if}
{/block}
