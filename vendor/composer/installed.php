<?php return array(
    'root' => array(
        'name' => 'arts/fluid-design-system',
        'pretty_version' => 'v1.1.2',
        'version' => '1.1.2.0',
        'reference' => '35cb6c99498a67515523efaec4524e24a0d9468a',
        'type' => 'wordpress-plugin',
        'install_path' => __DIR__ . '/../../',
        'aliases' => array(),
        'dev' => false,
    ),
    'versions' => array(
        'arts/elementor-extension' => array(
            'pretty_version' => 'dev-master',
            'version' => 'dev-master',
            'reference' => '8af067b472340b75c9934df37ccb3f9e17a64ed6',
            'type' => 'library',
            'install_path' => __DIR__ . '/../arts/elementor-extension',
            'aliases' => array(
                0 => '9999999-dev',
            ),
            'dev_requirement' => false,
        ),
        'arts/fluid-design-system' => array(
            'pretty_version' => 'v1.1.2',
            'version' => '1.1.2.0',
            'reference' => '35cb6c99498a67515523efaec4524e24a0d9468a',
            'type' => 'wordpress-plugin',
            'install_path' => __DIR__ . '/../../',
            'aliases' => array(),
            'dev_requirement' => false,
        ),
        'arts/utilities' => array(
            'pretty_version' => 'dev-master',
            'version' => 'dev-master',
            'reference' => 'c3c3faa67f3bd77fe3a1ff3d8f60de0b05581bc8',
            'type' => 'library',
            'install_path' => __DIR__ . '/../arts/utilities',
            'aliases' => array(
                0 => '9999999-dev',
            ),
            'dev_requirement' => false,
        ),
    ),
);
