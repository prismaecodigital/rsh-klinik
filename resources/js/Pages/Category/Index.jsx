import React, { useState } from 'react';
import { useForm } from '@inertiajs/react';
import DashboardLayout from '@/Layouts/DashboardLayout';
import Breadcrumb from '@/Components/Breadcrumb/Breadcrumb';
import Table from '@/Components/Table/Table';
import Modal from '@/Components/Modal/Modal';
import FieldGroup from '@/Components/Form/FieldGroup';
import Select from '@/Components/Form/Select';
import ConfirmDelete from '@/Components/Notification/ConfirmDelete';
import Can from '@/Components/Can';
import { SaveButton, CancelButton } from '@/Components/Button/Buttons';
import { Plus } from 'lucide-react';

const typeOptions = [
  { value: 'category', label: 'Category' },
  { value: 'tag', label: 'Tag' },
];

function CategoryIndex({ categories, tags }) {
  const categoryRows = categories.data ?? categories;
  const tagRows = tags.data ?? tags;
  const [modalType, setModalType] = useState(null);

  const { data, setData, post, processing, errors, reset } = useForm({
    type: 'category',
    name: { en: '', id: '' },
    cat_desc: { en: '', id: '' },
  });

  const openModal = (type) => {
    reset();
    setData('type', type);
    setModalType(type);
  };

  const submit = (event) => {
    event.preventDefault();
    post(route('cms.categories.store'), {
      preserveScroll: true,
      onSuccess: () => setModalType(null),
    });
  };

  const nameField = (lang) => (
    <FieldGroup label={`Name (${lang.toUpperCase()})`} required errors={[errors[`name.${lang}`]]}>
      <input
        type="text"
        value={data.name[lang]}
        onChange={(event) => setData('name', { ...data.name, [lang]: event.target.value })}
        className="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
      />
    </FieldGroup>
  );

  return (
    <>
      <Breadcrumb title="Categories & Tags" pageName="List" />

      <div className="grid grid-cols-1 gap-6 xl:grid-cols-2">
        <div className="content-box">
          <div className="mb-5 flex items-center justify-between">
            <h3 className="cms--sub-heading">Categories</h3>
            <Can permission="categories.create">
              <button
                type="button"
                onClick={() => openModal('category')}
                className="inline-flex h-9 items-center gap-1.5 rounded-[10px] bg-brand-500 px-3 text-sm font-medium text-white shadow-theme-xs hover:bg-brand-600"
              >
                <Plus className="size-4" /> New
              </button>
            </Can>
          </div>

          <Table
            columns={[
              { label: 'Name', render: (category) => <span className="font-medium text-gray-800 dark:text-white/90">{category.name?.en}</span> },
              { label: 'Slug', render: (category) => category.slug?.en },
              {
                label: '',
                className: 'w-16',
                render: (category) => (
                  <div className="flex justify-end">
                    <Can permission="categories.delete">
                      <ConfirmDelete
                        href={route('cms.del-category.destroy', category.id)}
                        item={`category "${category.name?.en}"`}
                      />
                    </Can>
                  </div>
                ),
              },
            ]}
            rows={categoryRows}
            emptyText="No categories found"
          />
        </div>

        <div className="content-box">
          <div className="mb-5 flex items-center justify-between">
            <h3 className="cms--sub-heading">Tags</h3>
            <Can permission="categories.create">
              <button
                type="button"
                onClick={() => openModal('tag')}
                className="inline-flex h-9 items-center gap-1.5 rounded-[10px] bg-brand-500 px-3 text-sm font-medium text-white shadow-theme-xs hover:bg-brand-600"
              >
                <Plus className="size-4" /> New
              </button>
            </Can>
          </div>

          <Table
            columns={[
              { label: 'Name', render: (tag) => <span className="font-medium text-gray-800 dark:text-white/90">{tag.name?.en}</span> },
              { label: 'Name (ID)', render: (tag) => tag.name?.id },
              {
                label: '',
                className: 'w-16',
                render: (tag) => (
                  <div className="flex justify-end">
                    <Can permission="categories.delete">
                      <ConfirmDelete href={route('cms.del-tag.destroy', tag.id)} item={`tag "${tag.name?.en}"`} />
                    </Can>
                  </div>
                ),
              },
            ]}
            rows={tagRows}
            emptyText="No tags found"
          />
        </div>
      </div>

      <Modal open={modalType !== null} onClose={() => setModalType(null)} title={modalType === 'tag' ? 'New tag' : 'New category'}>
        <form onSubmit={submit} className="flex flex-col gap-4">
          <Select
            label="Type"
            type="dropdown"
            options={typeOptions}
            value={typeOptions.find((option) => option.value === data.type)}
            onChange={(option) => setData('type', option?.value ?? 'category')}
          />

          {nameField('en')}
          {nameField('id')}

          {data.type === 'category' && (
            <>
              <FieldGroup label="Description (EN)" required errors={[errors['cat_desc.en']]}>
                <textarea
                  rows={3}
                  value={data.cat_desc.en}
                  onChange={(event) => setData('cat_desc', { ...data.cat_desc, en: event.target.value })}
                  className="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                />
              </FieldGroup>
              <FieldGroup label="Description (ID)" required errors={[errors['cat_desc.id']]}>
                <textarea
                  rows={3}
                  value={data.cat_desc.id}
                  onChange={(event) => setData('cat_desc', { ...data.cat_desc, id: event.target.value })}
                  className="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                />
              </FieldGroup>
            </>
          )}

          <div className="mt-2 flex justify-end gap-3">
            <CancelButton onClick={() => setModalType(null)} />
            <SaveButton processing={processing} />
          </div>
        </form>
      </Modal>
    </>
  );
}

CategoryIndex.layout = (page) => <DashboardLayout title="Categories & Tags" children={page} />;

export default CategoryIndex;

