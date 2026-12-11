import React, { useState } from 'react';
import { useForm } from '@inertiajs/react';
import ReactQuill from 'react-quill';
import 'react-quill/dist/quill.snow.css';
import clsx from 'clsx';
import FieldGroup from '@/Components/Form/FieldGroup';
import TextInput from '@/Components/Form/TextInput';
import TextArea from '@/Components/Form/TextArea';
import Select from '@/Components/Form/Select';
import { SaveButton } from '@/Components/Button/Buttons';
import { Toast } from '@/Utils/toast';

const languages = [
  { key: 'en', label: 'EN' },
  { key: 'id', label: 'ID' },
];

const slugify = (value) =>
  value
    .toLowerCase()
    .replace(/[^a-z0-9\s-]/g, '')
    .trim()
    .replace(/[\s_]+/g, '-')
    .replace(/-+/g, '-');

const quillModules = {
  toolbar: [
    [{ header: [1, 2, 3, false] }],
    ['bold', 'italic', 'underline', 'strike'],
    [{ list: 'ordered' }, { list: 'bullet' }],
    ['link'],
    ['clean'],
  ],
};

const toOptions = (models) =>
  (models ?? []).map((model) => ({ value: model.id, label: model.name?.en || model.name?.id || '' }));

export default function ArticleForm({ mode, article, categories, tags, faqs }) {
  const isEdit = mode === 'edit';
  const [language, setLanguage] = useState('en');
  const [coverPreview, setCoverPreview] = useState(article?.cover ?? null);

  const categoryOptions = toOptions(categories);
  const tagOptions = toOptions(tags);
  const faqOptions = faqs ?? [];

  const { data, setData, post, processing, errors, transform } = useForm({
    category: article?.category ?? null,
    title: article?.title ?? { en: '', id: '' },
    slug: article?.slug ?? { en: '', id: '' },
    excerpt: article?.excerpt ?? { en: '', id: '' },
    content: article?.content ?? { en: '', id: '' },
    alt: article?.alt ?? { en: '', id: '' },
    status: article?.status ?? 'draft',
    published_at: article?.published_at ? article.published_at.replace(' ', 'T').slice(0, 16) : null,
    cover: null,
    tags: article?.tags ?? [],
    faqs: article?.faqs ?? [],
  });

  const setLangField = (field, value) => setData(field, { ...data[field], [language]: value });

  const setTitle = (value) => {
    const update = { title: { ...data.title, [language]: value } };

    if (!isEdit) {
      update.slug = { ...data.slug, [language]: slugify(value) };
    }

    setData(update);
  };

  const onCoverChange = (event) => {
    const file = event.target.files[0] ?? null;
    setData('cover', file);
    setCoverPreview(file ? URL.createObjectURL(file) : (article?.cover ?? null));
  };

  transform((values) => ({
    ...values,
    published_at: values.published_at ? `${values.published_at}:00` : null,
  }));

  const submit = (event) => {
    event.preventDefault();
    const url = isEdit ? route('cms.articles.update-post', article.id) : route('cms.articles.store');

    post(url, {
      forceFormData: true,
      preserveScroll: true,
      onError: (formErrors) => {
        if (formErrors.error) {
          Toast.error(formErrors.error);
        }
      },
    });
  };

  const inputErrors = (field) => [errors[`${field}.${language}`], errors[field]];

  return (
    <form onSubmit={submit} className="flex flex-col gap-5">
      <div className="flex gap-2">
        {languages.map((lang) => (
          <button
            key={lang.key}
            type="button"
            onClick={() => setLanguage(lang.key)}
            className={clsx(
              'rounded-lg px-4 py-1.5 text-sm font-medium transition',
              language === lang.key
                ? 'bg-brand-500 text-white'
                : 'bg-gray-100 text-gray-600 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-400',
            )}
          >
            {lang.label}
          </button>
        ))}
      </div>

      <div className="grid grid-cols-1 gap-5 xl:grid-cols-2">
        <FieldGroup label={`Title (${language.toUpperCase()})`} required errors={inputErrors('title')}>
          <input
            type="text"
            value={data.title[language]}
            onChange={(event) => setTitle(event.target.value)}
            className="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
          />
        </FieldGroup>

        <FieldGroup label={`Slug (${language.toUpperCase()})`} required errors={inputErrors('slug')}>
          <input
            type="text"
            value={data.slug[language]}
            onChange={(event) => setLangField('slug', event.target.value)}
            className="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
          />
        </FieldGroup>
      </div>

      <FieldGroup label={`Excerpt (${language.toUpperCase()})`} errors={inputErrors('excerpt')}>
        <textarea
          rows={3}
          value={data.excerpt[language]}
          onChange={(event) => setLangField('excerpt', event.target.value)}
          className="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
        />
      </FieldGroup>

      <FieldGroup label={`Content (${language.toUpperCase()})`} required errors={inputErrors('content')}>
        <div className="rounded-lg border border-gray-300 bg-white dark:border-gray-700 dark:bg-gray-900 [&_.ql-container]:min-h-[200px] [&_.ql-editor]:text-sm">
          <ReactQuill theme="snow" value={data.content[language]} onChange={(value) => setLangField('content', value)} modules={quillModules} />
        </div>
      </FieldGroup>

      <div className="grid grid-cols-1 gap-5 xl:grid-cols-3">
        <Select
          label="Category"
          type="required"
          options={categoryOptions}
          value={categoryOptions.find((option) => option.value === data.category) ?? null}
          onChange={(option) => setData('category', option?.value ?? null)}
          errors={[errors.category]}
        />
        <Select
          label="Status"
          type="dropdown"
          options={[
            { value: 'draft', label: 'Draft' },
            { value: 'published', label: 'Published' },
          ]}
          value={{ value: data.status, label: data.status === 'published' ? 'Published' : 'Draft' }}
          onChange={(option) => setData('status', option?.value ?? 'draft')}
          errors={[errors.status]}
        />
        <TextInput
          label="Publish date"
          type="datetime-local"
          value={data.published_at ?? ''}
          onChange={(event) => setData('published_at', event.target.value || null)}
          errors={[errors.published_at]}
        />
      </div>

      <div className="grid grid-cols-1 gap-5 xl:grid-cols-2">
        <Select
          label="Tags"
          type="search"
          isMulti
          options={tagOptions}
          value={tagOptions.filter((option) => data.tags.includes(option.value))}
          onChange={(options) => setData('tags', options.map((option) => option.value))}
          errors={[errors.tags]}
        />
        <Select
          label="FAQs"
          type="search"
          isMulti
          options={faqOptions}
          value={faqOptions.filter((option) => data.faqs.includes(option.value))}
          onChange={(options) => setData('faqs', options.map((option) => option.value))}
          errors={[errors.faqs]}
        />
      </div>

      <div className="grid grid-cols-1 gap-5 xl:grid-cols-2">
        <FieldGroup label="Cover image" errors={[errors.cover]}>
          <input
            type="file"
            accept="image/png,image/jpeg,image/webp"
            onChange={onCoverChange}
            className="h-11 w-full rounded-lg border border-gray-300 bg-white text-sm text-gray-800 shadow-theme-xs file:me-4 file:h-full file:border-0 file:bg-gray-100 file:px-4 file:text-sm file:text-gray-700 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:file:bg-gray-800 dark:file:text-gray-300"
          />
          {coverPreview && <img src={coverPreview} alt="Cover preview" className="mt-3 h-36 rounded-lg border border-gray-200 object-cover dark:border-gray-700" />}
          {isEdit && <p className="mt-1.5 text-xs text-gray-400">Leave empty to keep the current cover.</p>}
        </FieldGroup>

        <FieldGroup label={`Cover alt text (${language.toUpperCase()})`} errors={inputErrors('alt')}>
          <input
            type="text"
            value={data.alt[language]}
            onChange={(event) => setLangField('alt', event.target.value)}
            className="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
          />
        </FieldGroup>
      </div>

      <div className="flex justify-end">
        <SaveButton processing={processing} />
      </div>
    </form>
  );
}

