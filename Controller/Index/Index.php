/**
 * Index.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\BillTrustSso\Controller\Index;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;

    /**
     * Index class
     *
     * @extends Action
     */
class Index extends Action
{
    protected $resultPageFactory;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param PageFactory $resultPageFactory
         * @return void
         */
public function __construct(
        Context $context,
        PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $resultPage = $this->resultPageFactory->create(); // Set variable value
        $resultPage->getConfig()->getTitle()->set(__('BillTrust SSO'));
        return $resultPage;
    }
}
