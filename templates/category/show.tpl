{extends file="layouts/main.tpl"}

{block name="title"}{$category->getName()} - Blog{/block}

{block name="content"}
    <h2>{$category->getName()}</h2>
    <div class="category-description">
        {$category->getDescription()}
    </div>

    <form method="get" id="sort-form">
        <label for="sort">Sort by:</label>
        <select name="sort" id="sort" onchange="this.form.submit()">
            <option value="date" {if $sort == 'date'}selected{/if}>Publish date</option>
            <option value="views" {if $sort == 'views'}selected{/if}>Views</option>
        </select>

        {if $currentPage > 1}
            <input type="hidden" name="page" value="1">
        {/if}
    </form>

    <div class="posts">
        {foreach $posts as $post}
            <div class="post">
                <h3><a href="/post/{$post->getId()}">{$post->getTitle()}</a></h3>
                <div class="post-published-at">
                    Published at: {$post->getPublishedAt()|date_format:"%A, %B %e, %Y"}
                </div>
                <div class="post-views">
                    Views: {$post->getViews()}
                </div>
            </div>
        {/foreach}
    </div>

    {if $totalPages > 1}
        <div class="pagination">
            {for $i=1 to $totalPages}
                <a href="?sort={$sort}&page={$i}"
                class="{if $i == $currentPage}is-active{/if}">
                    {$i}
                </a>
            {/for}
        </div>
    {/if}
{/block}
