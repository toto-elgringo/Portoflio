<?php
return [
  'home_sections' => [
    'label' => 'Home',
    'pk' => 'id',
    'fields' => [
      'title' => ['type' => 'text', 'required' => true, 'label' => 'Titre'],
      'description' => ['type' => 'textarea', 'label' => 'Description'],
      'image_path' => ['type' => 'file', 'label' => 'Image', 'accept' => 'image/*', 'upload' => 'images'],
      'video_path' => ['type' => 'file', 'label' => 'Vidéo', 'accept' => 'video/*', 'upload' => 'videos'],
      'stacks_text' => ['type' => 'textarea', 'label' => 'Stacks apprises'],
      'skills_text' => ['type' => 'textarea', 'label' => 'Compétences'],
      'duration_text' => ['type' => 'text', 'label' => 'Durée'],
      'link_url' => ['type' => 'text', 'label' => 'Lien'],
      'sort_order' => ['type' => 'number', 'label' => 'Ordre', 'default' => 0],
    ]
  ],
  'certifications' => [
    'label' => 'Certifications',
    'pk' => 'id',
    'fields' => [
      'category' => ['type' => 'select', 'label' => 'Catégorie', 'options' => ['diplôme', 'certification', 'formation']],
      'title' => ['type' => 'text', 'required' => true, 'label' => 'Titre'],
      'cert_date' => ['type' => 'date', 'label' => 'Date'],
      'description' => ['type' => 'textarea', 'label' => 'Description'],
      'stacks_text' => ['type' => 'textarea', 'label' => 'Stacks'],
      'skills_text' => ['type' => 'textarea', 'label' => 'Compétences'],
      'image_path' => ['type' => 'file', 'label' => 'Image', 'accept' => 'image/*', 'upload' => 'images'],
      'sort_order' => ['type' => 'number', 'label' => 'Ordre', 'default' => 0],
    ]
  ],
  'learning_blocks' => [
    'label' => 'Timeline',
    'pk' => 'id',
    'fields' => [
      'title' => ['type' => 'text', 'required' => true, 'label' => 'Titre'],
      'description' => ['type' => 'textarea', 'label' => 'Description'],
      'block_date' => ['type' => 'date', 'label' => 'Date'],
      'stacks_text' => ['type' => 'textarea', 'label' => 'Stacks'],
      'sort_order' => ['type' => 'number', 'label' => 'Ordre', 'default' => 0],
    ]
  ],
  'about_projects' => [
    'label' => 'About',
    'pk' => 'id',
    'fields' => [
      'title' => ['type' => 'text', 'required' => true, 'label' => 'Titre'],
      'description' => ['type' => 'textarea', 'label' => 'Description'],
      'image_path' => ['type' => 'file', 'label' => 'Image', 'accept' => 'image/*', 'upload' => 'images'],
      'stacks_text' => ['type' => 'textarea', 'label' => 'Stacks'],
      'skills_text' => ['type' => 'textarea', 'label' => 'Compétences'],
      'duration_text' => ['type' => 'text', 'label' => 'Durée'],
      'link_url' => ['type' => 'text', 'label' => 'Lien'],
      'sort_order' => ['type' => 'number', 'label' => 'Ordre', 'default' => 0],
    ]
  ],
];
