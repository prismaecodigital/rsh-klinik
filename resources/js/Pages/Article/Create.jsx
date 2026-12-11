import React from 'react';
import DashboardLayout from '@/Layouts/DashboardLayout';
import Breadcrumb from '@/Components/Breadcrumb/Breadcrumb';
import ArticleForm from './Partials/ArticleForm';

function ArticleCreate({ categories, tags, faqs }) {
  return (
    <>
      <Breadcrumb
        title="Create article"
        pageName="Create"
        prevPage={[{ text: 'Articles', link: route('cms.articles.index') }]}
      />

      <div className="content-box">
        <ArticleForm mode="create" article={null} categories={categories} tags={tags} faqs={faqs} />
      </div>
    </>
  );
}

ArticleCreate.layout = (page) => <DashboardLayout title="Create article" children={page} />;

export default ArticleCreate;

