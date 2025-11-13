<?php

namespace Vodacom\HyvaHero\ViewModel;

use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;
use Magento\Framework\View\Element\Block\ArgumentInterface;


class ProductList implements ArgumentInterface
{
    private $productCollectionFactory;
    public function __construct(
        ProductCollectionFactory $productCollectionFactory
    ) {
        $this->productCollectionFactory = $productCollectionFactory;
    }

    public function getProducts() :\Magento\Catalog\Model\ResourceModel\Product\Collection {
        $collection = $this->productCollectionFactory->create();
        $collection->addAttributeToSelect("*");
        $collection->setPageSize(4);

        return $collection;

    }
}