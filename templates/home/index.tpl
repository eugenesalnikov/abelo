{extends file="layouts/main.tpl"}

{block name="title"}Categories list - Blog{/block}

{block name="content"}
    <h1>Categories list</h1>
    {foreach $data as $item}

        <section class="category-block">
            <h2>{$item.category->getName()}</h2>
            <h3>{$item.category->getDescription()}</h3>
            <ul class="last-posts">
                {foreach $item.posts as $post}
                    <li>
                        <a href="/post/{$post->getId()}">{$post->getTitle()}</a>
                    </li>
                {/foreach}
                <a class="all-posts-link" href="/category/{$item.category->getId()}">All posts →</a>
            </ul>
        </section>

    {/foreach}
{/block}
