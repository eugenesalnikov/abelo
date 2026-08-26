{extends file="layouts/main.tpl"}

{block name="title"}Categories list - Blog{/block}

{block name="content"}
    <h1>Categories list</h1>
    {foreach $data as $item}
        <h2>{$item.category->getName()}</h2>
        <h3>{$item.category->getDescription()}</h3>
        <div class="last-posts">
            {foreach $item.posts as $post}
                <div class="last-post">
                    <a href="/post/{$post->getId()}">{$post->getTitle()}</a>
                </div>
            {/foreach}
            <a href="/category/{$item.category->getId()}">All posts</a>
        </div>
    {/foreach}
{/block}
