{extends file="layouts/main.tpl"}

{block name="title"}{$post->getTitle()} - Blog{/block}

{block name="content"}
    <h1>{$post->getTitle()}</h1>
    {if $post->getDescription()}
        <p>{$post->getDescription()}</p>
    {/if}
    <div class="post">
        {if $post->getImage()}
            <div class="post-image">
                <img src="/uploads/posts/{$post->getImage()}" alt="{$post->getTitle()}">
            </div>
        {/if}
        {$post->getContent()}
    </div>
    <div class="post-published-at">
        Published at: {$post->getPublishedAt()|date_format:"%A, %B %e, %Y"}
    </div>
    <div class="post-views">
        Views: {$post->getViews()}
    </div>
    {if $similarPosts}
        <div class="similar">
            <h3>Similar posts:</h3>
            {foreach $similarPosts as $similarPost}
                <a href="/post/{$similarPost->getId()}">{$similarPost->getTitle()}</a>
            {/foreach}
        </div>
    {/if}
{/block}
