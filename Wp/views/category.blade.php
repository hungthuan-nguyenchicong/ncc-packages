<x-wp-comp::layout>
    {{ debug($data) }}
    @if ($data)
        <x-wp-comp::category.cat-card :data="$data['cat_card']" />
        <x-wp-comp::category.cat-posts :data="$data['cat_posts']" />
    @endif
</x-wp-comp::layout>
