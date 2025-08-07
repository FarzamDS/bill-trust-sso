/**
 * BillTrustCertificates.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\BillTrustSso\Model\Config\Backend;
use Magento\Config\Model\Config\Backend\File; 
use DS\BillTrustSso\Helper\Data as SsoHelper;
use Magento\Framework\Model\Context;
use Magento\Framework\Registry;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\Cache\TypeListInterface;
use Magento\MediaStorage\Model\File\UploaderFactory;
use Magento\Config\Model\Config\Backend\File\RequestData\RequestDataInterface;
use Magento\Framework\Filesystem;
use Magento\Framework\Model\ResourceModel\AbstractResource;
use Magento\Framework\Data\Collection\AbstractDb;

    /**
     * BillTrustCertificates class
     *
     * @extends File
     */
class BillTrustCertificates extends File
{
    private $ssoHelper;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param Registry $registry
         * @param ScopeConfigInterface $config
         * @param TypeListInterface $cacheTypeList
         * @param UploaderFactory $uploaderFactory
         * @param RequestDataInterface $requestData
         * @param Filesystem $filesystem
         * @param AbstractResource $resource = null
         * @param AbstractDb $resourceCollection = null
         * @param SsoHelper $ssoHelper
         * @param array $data = []
         * @return void
         */
public function __construct(
        Context $context,
        Registry $registry,
        ScopeConfigInterface $config,
        TypeListInterface $cacheTypeList,
        UploaderFactory $uploaderFactory,
        RequestDataInterface $requestData,
        Filesystem $filesystem,
        AbstractResource $resource = null,
        AbstractDb $resourceCollection = null,
        SsoHelper $ssoHelper,
        array $data = []
    ) {
        $this->ssoHelper = $ssoHelper; // Set variable value
        parent::__construct(
            $context,
            $registry,
            $config,
            $cacheTypeList,
            $uploaderFactory,
            $requestData,
            $filesystem,
            $resource,
            $resourceCollection,
            $data
        );
    }
    
        /**
         * getAllowedExtensions method
         * @return void
         */
public function getAllowedExtensions() {
        return ['pem', 'crt'];
    }
    
        /**
         * _getUploadDir method
         * @return void
         */
protected function _getUploadDir()
    {
        return $this->ssoHelper->getCertificateDirectoryPath();
    }
