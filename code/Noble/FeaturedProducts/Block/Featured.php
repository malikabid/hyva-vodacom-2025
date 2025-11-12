<?php

namespace Noble\FeaturedProducts\Block;

use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;

class Featured extends Template
{

    /**
     * Summary of productCollectionFactory
     * @var ProductCollectionFactory productCollectionFactory
     */
    protected $productCollectionFactory;

    public function __construct(
        Context $context,
        ProductCollectionFactory $productCollectionFactory,
        array $data = []
    ) {
        $this->productCollectionFactory = $productCollectionFactory;
        parent::__construct($context, $data);
    }

    public function getProductCollection(){
        $collection = $this->productCollectionFactory->create();
        $collection->addAttributeToSelect(['name','price','small_image']);
        $collection->setPageSize(10);
        $collection->setCurPage(1);

        return $collection;
    }
}