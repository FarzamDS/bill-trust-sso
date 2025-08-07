/**
 * AddBilltrustSettingAttributes.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\BillTrustSso\Setup\Patch\Data;
use Magento\Customer\Model\Customer;
use Magento\Customer\Setup\CustomerSetupFactory;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Eav\Model\Entity\Attribute\SetFactory as AttributeSetFactory;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;

    /**
     * AddBilltrustSettingAttributes class
     * @implements DataPatchInterface
     */
class AddBilltrustSettingAttributes implements DataPatchInterface
{
    protected $moduleDataSetup;
    protected $customerSetupFactory;
    protected $attributeSetFactory;
    
        /**
         * __construct method
         *
         * @param ModuleDataSetupInterface $moduleDataSetup
         * @param CustomerSetupFactory $customerSetupFactory
         * @param AttributeSetFactory $attributeSetFactory
         * @return void
         */
public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        CustomerSetupFactory $customerSetupFactory,
        AttributeSetFactory $attributeSetFactory
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->customerSetupFactory = $customerSetupFactory;
        $this->attributeSetFactory = $attributeSetFactory;
    }
    
        /**
         * apply method
         * @return void
         */
public function apply()
    {
        $customerSetup = $this->customerSetupFactory->create(['setup' => $this->moduleDataSetup]); // Set variable value
        $customerEntity = $customerSetup->getEavConfig()->getEntityType(Customer::ENTITY); // Set variable value
        $attributeSetId = $customerEntity->getDefaultAttributeSetId(); // Set variable value
        $attributeSet = $this->attributeSetFactory->create(); // Set variable value
        $attributeGroupId = $attributeSet->getDefaultGroupId($attributeSetId); // Set variable value
        $customerSetup->addAttribute(
            Customer::ENTITY,
            'billtrust_enabledisable',
            [
                'type' => 'int',
                'label' => 'BillTrust Enabled',
                'input' => 'select',
                'validate_rules' => '',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Boolean',
                'required' => true,
                'sort_order' => 210,
                'position' => 210,
                'visible' => true,
                'user_defined' => true,
                'unique' => false,
                'system' => false,
                'default' => '1',
                "note" => "BillTrust Enabled",
            ]
        );
        $attribute = $customerSetup->getEavConfig()->getAttribute(
            Customer::ENTITY,
            'billtrust_enabledisable'
        ); // Set variable value
        $attribute->addData(
            [
                'attribute_set_id' => $attributeSetId,
                'attribute_group_id' => $attributeGroupId,
                'used_in_forms' => [
                    'adminhtml_customer'
                ],
            ]
        );
        $attribute->save();
        $customerSetup->addAttribute(
            Customer::ENTITY,
            'billtrust_account_numbers',
            [
                'type' => 'varchar',
                'label' => 'BillTrust Account Numbers (AN)',
                'input' => 'text',
                'validate_rules' => '',
                'required' => false,
                'sort_order' => 220,
                'position' => 220,
                'visible' => true,
                'user_defined' => true,
                'unique' => false,
                'system' => false,
                "note" => "Uses SHIMS Account Ids when empty",
            ]
        );
        $attribute = $customerSetup->getEavConfig()->getAttribute(
            Customer::ENTITY,
            'billtrust_account_numbers'
        ); // Set variable value
        $attribute->addData(
            [
                'attribute_set_id' => $attributeSetId,
                'attribute_group_id' => $attributeGroupId,
                'used_in_forms' => [
                    'adminhtml_customer'
                ],
            ]
        );
        $attribute->save();
        $customerSetup->addAttribute(
            Customer::ENTITY,
            'billtrust_email_notify',
            [
                'type' => 'int',
                'label' => 'BillTrust Email Notify (EN)',
                'input' => 'select',
                'validate_rules' => '',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Boolean',
                'required' => true,
                'sort_order' => 230,
                'position' => 230,
                'visible' => true,
                'user_defined' => true,
                'unique' => false,
                'system' => false,
                'default' => '1',
                "note" => "BillTrust Email Notify",
            ]
        );
        $attribute = $customerSetup->getEavConfig()->getAttribute(
            Customer::ENTITY,
            'billtrust_email_notify'
        ); // Set variable value
        $attribute->addData(
            [
                'attribute_set_id' => $attributeSetId,
                'attribute_group_id' => $attributeGroupId,
                'used_in_forms' => [
                    'adminhtml_customer'
                ],
            ]
        );
        $attribute->save();
        $customerSetup->addAttribute(
            Customer::ENTITY,
            'billtrust_email_confirmations',
            [
                'type' => 'int',
                'label' => 'BillTrust Email Confirmations (EC)',
                'input' => 'select',
                'validate_rules' => '',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Boolean',
                'required' => true,
                'sort_order' => 240,
                'position' => 240,
                'visible' => true,
                'user_defined' => true,
                'unique' => false,
                'system' => false,
                'default' => '1',
                "note" => "BillTrust Email Confirmations",
            ]
        );
        $attribute = $customerSetup->getEavConfig()->getAttribute(
            Customer::ENTITY,
            'billtrust_email_confirmations'
        ); // Set variable value
        $attribute->addData(
            [
                'attribute_set_id' => $attributeSetId,
                'attribute_group_id' => $attributeGroupId,
                'used_in_forms' => [
                    'adminhtml_customer'
                ],
            ]
        );
        $attribute->save();
        $customerSetup->addAttribute(
            Customer::ENTITY,
            'billtrust_make_payments_privilege',
            [
                'type' => 'int',
                'label' => 'BillTrust Make Payments Privilege (MP)',
                'input' => 'select',
                'validate_rules' => '',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Boolean',
                'required' => true,
                'sort_order' => 250,
                'position' => 250,
                'visible' => true,
                'user_defined' => true,
                'unique' => false,
                'system' => false,
                'default' => '1',
                "note" => "BillTrust Make Payments Privilege",
            ]
        );
        $attribute = $customerSetup->getEavConfig()->getAttribute(
            Customer::ENTITY,
            'billtrust_make_payments_privilege'
        ); // Set variable value
        $attribute->addData(
            [
                'attribute_set_id' => $attributeSetId,
                'attribute_group_id' => $attributeGroupId,
                'used_in_forms' => [
                    'adminhtml_customer'
                ],
            ]
        );
        $attribute->save();
        $customerSetup->addAttribute(
            Customer::ENTITY,
            'billtrust_download_data',
            [
                'type' => 'int',
                'label' => 'BillTrust Download Data (DD)',
                'input' => 'select',
                'validate_rules' => '',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Boolean',
                'required' => true,
                'sort_order' => 260,
                'position' => 260,
                'visible' => true,
                'user_defined' => true,
                'unique' => false,
                'system' => false,
                'default' => '1',
                "note" => "BillTrust Download Data",
            ]
        );
        $attribute = $customerSetup->getEavConfig()->getAttribute(
            Customer::ENTITY,
            'billtrust_download_data'
        ); // Set variable value
        $attribute->addData(
            [
                'attribute_set_id' => $attributeSetId,
                'attribute_group_id' => $attributeGroupId,
                'used_in_forms' => [
                    'adminhtml_customer'
                ],
            ]
        );
        $attribute->save();
    }
    
        /**
         * getDependencies method
         * @return void
         */
public static function getDependencies()
    {
        return [];
    }
    
        /**
         * getAliases method
         * @return void
         */
public function getAliases()
    {
        return [];
    }
}
