<?php
namespace Ncc\Wp\Categories;

use Corcel\Model\Taxonomy;

class CategoryLoader extends Taxonomy
{
    protected $connection = 'wp';

    public function loader(string $slug = '')
    {
        return $this->getDataCat($slug);
    }

    private function catLoader(string $slug = '')
    {
        return $this::category()->slug($slug)->firstOrFail();
    }
    // get all data category slug
    private function getDataCat(string $slug = '')
    {
        $objCat = $this->catLoader($slug);
        $arrPosts = $this->getPosts($objCat);
        // dd($arrPosts);
        return [
            'cat_card' => $this->getCatCard($objCat),
            'cat_posts' => $arrPosts
        ];
    }

    private function getCatCard(object $objCat)
    {
        return [
            'name' => $objCat?->term->name ?? '',
            'description' => $objCat?->description ?? '',
        ];
    }

    // dev sidebar all categoris name => slug
    public function getAllCat()
    {
        $data = $this::category()->get()->all();
        return array_map(function($item){
            return [
                'name' => $item?->term?->name ?? '',
                'slug' => $item?->term?->slug ?? '',

            ];
        }, $data);
        //  app(\Ncc\Wp\Categories\CategoryLoader::class)->getAllCat();
    }

    // xu ly list sposts

    private function getPosts(object $objCat)
    {
        $data = $this->postsLoader($objCat)->all();
        return array_map(function($post){
            return $this->arrPost($post);
        }, $data);
    }

    private function postsLoader(object $objCat)
    {
        return $objCat->posts()->with(['thumbnail'])->get();
    }

    private function arrPost(object $objPost)
    {
        $hasThumbnail = $objPost->thumbnail && $objPost->thumbnail->attachment;
        $thumbnailFullUrl = $hasThumbnail ? $objPost->thumbnail->size('thumbnail')['url'] : '/uploads/default.jpg';
        $thumbnail_url = \Ncc\Wp\Utils\PathHelper::getRelativeUploadPath($thumbnailFullUrl);
        return [
            'post_title' => $objPost?->post_title ?? '',
            'post_excerpt' => $objPost?->post_excerpt ?? '',
            'thumbnail_url' => $thumbnail_url,
            'thumbnail_alt' => $hasThumbnail ? $objPost->thumbnail->attachment->alt : 'alt default'
        ];
    }

    // app(\Ncc\Wp\Categories\CategoryLoader::class)->loader();
}