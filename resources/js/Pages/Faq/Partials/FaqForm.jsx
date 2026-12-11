import React, { useState } from 'react';
import { useForm } from '@inertiajs/react';
import clsx from 'clsx';
import FieldGroup from '@/Components/Form/FieldGroup';
import Select from '@/Components/Form/Select';
import { SaveButton } from '@/Components/Button/Buttons';

const languages = [
  { key: 'en', label: 'EN' },
  { key: 'id', label: 'ID' },
];

const inputClass =
  'h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90';

const areaClass =
  'w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90';

export default function FaqForm({ mode, faq, categories }) {
  const isEdit = mode === 'edit';
  const [language, setLanguage] = useState('en');
  const categoryOptions = categories.map((category) => ({ value: category, label: category }));

  const { data, setData, post, put, processing, errors } = useForm({
    category: faq?.category ?? null,
    question: faq?.question ?? { en: '', id: '' },
    answer: faq?.answer ?? { en: '', id: '' },
  });

  const setLangField = (field, value) => setData(field, { ...data[field], [language]: value });

  const submit = (event) => {
    event.preventDefault();
    const options = { preserveScroll: true };

    if (isEdit) {
      put(route('cms.faqs.update', faq.id), options);
    } else {
      post(route('cms.faqs.store'), options);
    }
  };

  const inputErrors = (field) => [errors[`${field}.${language}`]];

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

      <Select
        label="Category"
        required
        type="required"
        options={categoryOptions}
        value={categoryOptions.find((option) => option.value === data.category) ?? null}
        onChange={(option) => setData('category', option?.value ?? null)}
        errors={[errors.category]}
      />

      <FieldGroup label={`Question (${language.toUpperCase()})`} required errors={inputErrors('question')}>
        <input type="text" value={data.question[language]} onChange={(event) => setLangField('question', event.target.value)} className={inputClass} />
      </FieldGroup>

      <FieldGroup label={`Answer (${language.toUpperCase()})`} required errors={inputErrors('answer')}>
        <textarea rows={5} value={data.answer[language]} onChange={(event) => setLangField('answer', event.target.value)} className={areaClass} />
      </FieldGroup>

      <div className="flex justify-end">
        <SaveButton processing={processing} />
      </div>
    </form>
  );
}

